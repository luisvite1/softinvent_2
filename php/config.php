<?php
// php/config.php

$host = 'localhost';
$user = 'root';       // usuario por defecto en XAMPP
$pass = '';           // contraseña vacía por defecto
$db   = 'softinvent';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die('Error de conexión: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');
