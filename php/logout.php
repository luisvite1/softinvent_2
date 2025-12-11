<?php
// php/logout.php
session_start();
session_unset();
session_destroy();

// Opcional: borrar cookies si las usas
// setcookie("algo", "", time() - 3600, "/");

header("Location: ../index.php");
exit;
