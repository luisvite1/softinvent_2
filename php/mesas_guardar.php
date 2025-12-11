<?php
// php/mesas_guardar.php
session_start();
require_once "config.php";

// Solo ADMIN


$id         = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nombre     = trim($_POST['nombre'] ?? '');
$capacidad  = (int)($_POST['capacidad'] ?? 0);
$ubicacion  = trim($_POST['ubicacion'] ?? '');
$estado     = trim($_POST['estado'] ?? 'LIBRE');

if ($nombre === '' || $capacidad <= 0 || $ubicacion === '') {
    // Podrías mandarlo con un mensaje de error, por ahora solo redirigimos
    header("Location: ../html/ControlMesas.php");
    exit;
}

if ($id > 0) {
    // UPDATE
    $sql = "UPDATE mesas
            SET nombre = ?, capacidad = ?, ubicacion = ?, estado = ?
            WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sissi", $nombre, $capacidad, $ubicacion, $estado, $id);
    $stmt->execute();
    $stmt->close();
} else {
    // INSERT
    $sql = "INSERT INTO mesas (nombre, capacidad, ubicacion, estado)
            VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("siss", $nombre, $capacidad, $ubicacion, $estado);
    $stmt->execute();
    $stmt->close();
}

// ¿Desde dónde se envió el formulario?
$origen = $_POST['origen'] ?? 'admin';

if ($origen === 'comandero') {
    // Regresar al comandero después de crear la mesa
    header("Location: ../html/Comandero.html"); // ajusta el nombre si tu archivo se llama distinto
} else {
    // Flujo normal del panel de administración
    header("Location: ../html/ControlMesas.php");
}
exit;