<?php
// php/login.php
session_start();
require_once "config.php";   // aquí tienes $mysqli

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso no permitido.");
}

$usuario  = trim($_POST['usuario']  ?? '');
$password = trim($_POST['password'] ?? '');

if ($usuario === '' || $password === '') {
    echo "<script>alert('Ingresa usuario y contraseña'); window.location='../index.php';</script>";
    exit;
}

// Buscar usuario
$stmt = $mysqli->prepare("
    SELECT id, nombre_completo, usuario, password_hash, rol, activo 
    FROM usuarios 
    WHERE usuario = ? 
    LIMIT 1
");
if (!$stmt) {
    die("Error al preparar la consulta: " . $mysqli->error);
}
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

// ¿Existe y está activo?
if (!$user || (isset($user['activo']) && (int)$user['activo'] !== 1)) {
    echo "<script>alert('Usuario no encontrado o inactivo'); window.location='../index.php';</script>";
    exit;
}

$stored = $user['password_hash'];

// --- Contraseña: hash o texto plano ---
$esHash = is_string($stored) && strpos($stored, '$2y$') === 0;

$ok = false;
if ($esHash) {
    $ok = password_verify($password, $stored);
} else {
    $ok = ($password === $stored);
}

if (!$ok) {
    echo "<script>alert('Contraseña incorrecta'); window.location='../index.php';</script>";
    exit;
}

// Login correcto: guardar sesión
$_SESSION["id_usuario"] = $user["id"];
$_SESSION["usuario"]    = $user["usuario"];
$_SESSION["nombre"]     = $user["nombre_completo"];
$_SESSION["rol"]        = $user["rol"];

$rol = strtoupper(trim($user["rol"] ?? ''));

if ($rol === 'ADMIN') {
    header("Location: http://localhost/APLICACIONESWEB/html/Admin.php");
    exit;
} else {
    header("Location: http://localhost/APLICACIONESWEB/html/Comandero.html");
    exit;
}
