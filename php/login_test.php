<?php
// php/login_test.php
require_once 'config.php';

echo "<pre>";
echo "LOGIN_TEST.PHP EJECUTADO\n\n";
echo "METODO: " . $_SERVER['REQUEST_METHOD'] . "\n\n";

echo "POST RECIBIDO:\n";
var_dump($_POST);

echo "\n\nSi ves esto, el formulario SÍ está llegando al PHP.\n";
