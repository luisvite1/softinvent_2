<?php
// php/register.php
session_start();
require_once 'config.php';

// Solo aceptar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido';
    exit;
}

$nombre   = trim($_POST['nombre']   ?? '');
$usuario  = trim($_POST['usuario']  ?? '');
$password = $_POST['password']      ?? '';
$rol      = $_POST['rol']           ?? '';  // MESERO/BARRA/SEGURIDAD/COCINA

// Validaciones básicas
$errores = [];

if ($nombre === '')  { $errores[] = 'Ingresa tu nombre completo.'; }
if ($usuario === '') { $errores[] = 'Ingresa un nombre de usuario.'; }
if (strlen($password) < 6) { $errores[] = 'La contraseña debe tener al menos 6 caracteres.'; }
$rolesPermitidos = ['MESERO','BARRA','SEGURIDAD','COCINA','ADMIN'];
if (!in_array($rol, $rolesPermitidos, true)) {
    $errores[] = 'Rol inválido.';
}

if ($errores) {
    // Muy simple: regresar al formulario con mensaje
    $_SESSION['register_error'] = implode(' ', $errores);
    header('Location: ../html/registro.html');
    exit;
}

// ¿Usuario ya existe?
$stmt = $mysqli->prepare('SELECT id FROM usuarios WHERE usuario = ? LIMIT 1');
$stmt->bind_param('s', $usuario);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION['register_error'] = 'El usuario ya existe, elige otro.';
    $stmt->close();
    header('Location: ../html/registro.html');
    exit;
}
$stmt->close();

// Insertar nuevo usuario
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $mysqli->prepare('
    INSERT INTO usuarios (nombre_completo, usuario, password_hash, rol)
    VALUES (?, ?, ?, ?)
');
$stmt->bind_param('ssss', $nombre, $usuario, $hash, $rol);

if ($stmt->execute()) {
    $_SESSION['register_success'] = 'Usuario registrado correctamente. Ahora puedes iniciar sesión.';
    header('Location: ../index.php');
} else {
    $_SESSION['register_error'] = 'Error al registrar usuario: ' . $stmt->error;
    header('Location: ../html/registro.html');
}
$stmt->close();
