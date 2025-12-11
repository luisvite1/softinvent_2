<?php
// php/api_guardar_pedido.php
session_start();
require_once "config.php"; // aquí está $mysqli

header('Content-Type: application/json; charset=utf-8');

// 1) Leer JSON del body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        'ok' => false,
        'error' => 'JSON inválido'
    ]);
    exit;
}

$mesa_id = $data['mesa_id'] ?? null;
$items   = $data['items']   ?? [];

if (!$mesa_id || !is_array($items) || count($items) === 0) {
    echo json_encode([
        'ok' => false,
        'error' => 'Datos incompletos (mesa o items)'
    ]);
    exit;
}

// Si manejas sesión de usuario, la tomamos aquí
$usuario_id = $_SESSION['user_id'] ?? null;

// 2) Calcular total
$total = 0;
foreach ($items as $it) {
    $cant   = (int)($it['cantidad'] ?? 0);
    $precio = (float)($it['precio'] ?? 0);
    $total += $cant * $precio;
}

if ($total <= 0) {
    echo json_encode([
        'ok' => false,
        'error' => 'Total inválido'
    ]);
    exit;
}

// 3) Usar transacción
$mysqli->begin_transaction();

try {
    // Insertar en pedidos
    $sql = "INSERT INTO pedidos (mesa_id, usuario_id, total, estado)
            VALUES (?, ?, ?, 'ABIERTO')";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("iid", $mesa_id, $usuario_id, $total);
    $stmt->execute();

    if ($stmt->affected_rows <= 0) {
        throw new Exception("No se pudo insertar el pedido");
    }

    $pedido_id = $stmt->insert_id;
    $stmt->close();

    // Insertar detalle
    $sqlDet = "INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario, subtotal)
               VALUES (?, ?, ?, ?, ?)";
    $stmtDet = $mysqli->prepare($sqlDet);

    foreach ($items as $it) {
        $prod_id  = (int)$it['producto_id'];
        $cant     = (int)$it['cantidad'];
        $precio   = (float)$it['precio'];
        $subtotal = $cant * $precio;

        $stmtDet->bind_param("iiidd", $pedido_id, $prod_id, $cant, $precio, $subtotal);
        $stmtDet->execute();

        if ($stmtDet->affected_rows <= 0) {
            throw new Exception("No se pudo insertar detalle para producto $prod_id");
        }
    }

    $stmtDet->close();

    // Confirmar
    $mysqli->commit();

    echo json_encode([
        'ok'        => true,
        'pedido_id' => $pedido_id,
        'total'     => $total
    ]);
} catch (Exception $e) {
    $mysqli->rollback();
    echo json_encode([
        'ok'    => false,
        'error' => $e->getMessage()
    ]);
}
