<?php
// php/auth.php
session_start();

// Si no hay usuario en sesión, mandamos al login real
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}
