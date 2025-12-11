<?php
require_once "config.php";
header('Content-Type: application/json; charset=utf-8');

$categoria = $_GET['categoria'] ?? 'todos';

if ($categoria === 'todos') {
    $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio,
                   c.slug AS categoria_slug, c.nombre AS categoria_nombre
            FROM productos p
            JOIN categorias c ON p.categoria_id = c.id
            WHERE p.activo = 1
            ORDER BY p.id";
    $stmt = $mysqli->prepare($sql);
} else {
    $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio,
                   c.slug AS categoria_slug, c.nombre AS categoria_nombre
            FROM productos p
            JOIN categorias c ON p.categoria_id = c.id
            WHERE p.activo = 1 AND c.slug = ?
            ORDER BY p.id";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $categoria);
}

$stmt->execute();
$result = $stmt->get_result();

$productos = [];
while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

echo json_encode($productos);
