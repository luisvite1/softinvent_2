<?php
// php/api_pedido_guardar.php
require_once 'config.php';   // misma config que usas en las otras APIs

header('Content-Type: application/json; charset=utf-8');

// 1) Leer JSON del fetch
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        'ok'    => false,
        'error' => 'JSON inválido',
    ]);
    exit;
}

$mesaId = isset($data['mesa_id']) ? (int)$data['mesa_id'] : 0;
$items  = $data['items'] ?? [];

if ($mesaId <= 0 || !is_array($items) || count($items) === 0) {
    echo json_encode([
        'ok'    => false,
        'error' => 'Datos incompletos (mesa o items).',
    ]);
    exit;
}

try {
    // 2) Empezar transacción
    $mysqli->begin_transaction();

    // 3) Insertar encabezado del pedido
    // Ajusta nombres de columnas a tu tabla "pedidos"
   $sqlPedido = "INSERT INTO pedidos (mesa_id, usuario_id, total, estado)
              VALUES (?, NULL, 0, 'ABIERTO')";

    $stmt = $mysqli->prepare($sqlPedido);
    $stmt->bind_param('i', $mesaId);
    $stmt->execute();

    $pedidoId = $stmt->insert_id;
    $stmt->close();

    // 4) Insertar cada detalle
    // Y calcular el total usando el precio actual del producto
    $total = 0;

    // Preparar una consulta para obtener el precio del producto
    $sqlPrecio = "SELECT precio FROM productos WHERE id = ?";
    $stmtPrecio = $mysqli->prepare($sqlPrecio);

    // Preparar el insert de detalle
    // Ajusta nombres de columnas a tu tabla "pedido_detalle"
    $sqlDetalle = "INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario)
                   VALUES (?, ?, ?, ?)";
    $stmtDetalle = $mysqli->prepare($sqlDetalle);

    foreach ($items as $it) {
        $productoId = (int)($it['producto_id'] ?? 0);
        $cantidad   = (int)($it['cantidad'] ?? 0);

        if ($productoId <= 0 || $cantidad <= 0) {
            continue;
        }

        // Obtener precio actual del producto
        $stmtPrecio->bind_param('i', $productoId);
        $stmtPrecio->execute();
        $resPrecio = $stmtPrecio->get_result()->fetch_assoc();

        if (!$resPrecio) {
            continue; // producto inexistente
        }

        $precio = (float)$resPrecio['precio'];

        // Insertar detalle
        $stmtDetalle->bind_param('iiid', $pedidoId, $productoId, $cantidad, $precio);
        $stmtDetalle->execute();

        $total += $precio * $cantidad;
    }

    $stmtPrecio->close();
    $stmtDetalle->close();

    // 5) Actualizar total del pedido
    $sqlUpdateTotal = "UPDATE pedidos SET total = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sqlUpdateTotal);
    $stmt->bind_param('di', $total, $pedidoId);
    $stmt->execute();
    $stmt->close();

    // 6) Confirmar transacción
    $mysqli->commit();

    echo json_encode([
        'ok'        => true,
        'pedido_id' => $pedidoId,
        'total'     => $total,
    ]);
} catch (Throwable $e) {
    // Si algo falla, revertimos
    $mysqli->rollback();

    echo json_encode([
        'ok'    => false,
        'error' => 'Excepción al guardar pedido: ' . $e->getMessage(),
    ]);
}
