<?php
// php/eliminar_usuario.php
require_once "auth.php";
require_once "config.php";

if (strtoupper($_SESSION["rol"] ?? "") !== "ADMIN") {
    header("Location: ../html/Admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"] ?? 0);

    if ($id > 0) {
        // (Opcional) impedir que el admin se borre a sí mismo:
        // if (isset($_SESSION["id"]) && $id === intval($_SESSION["id"])) { ... }

        $stmt = $mysqli->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: ../html/Usuarios.php");
exit;
