<?php
require_once "config.php"; // aquí está $mysqli

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id, nombre, capacidad, ubicacion, estado FROM mesas ORDER BY id";
$res = $mysqli->query($sql);

$mesas = [];
while ($row = $res->fetch_assoc()) {
    $mesas[] = $row;
}

echo json_encode($mesas);
