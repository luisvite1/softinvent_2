<?php
// php/mesas_eliminar.php
session_start();
require_once "config.php";



$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // OJO: si tienes pedidos que referencian esta mesa y hay FK,
    // el DELETE puede fallar. En ese caso podrías marcarla como "INACTIVA" en vez de borrar.
    $stmt = $mysqli->prepare("DELETE FROM mesas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../html/ControlMesas.php");
exit;
