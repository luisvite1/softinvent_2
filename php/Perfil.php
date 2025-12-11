<?php
require_once "../php/auth.php";

$nombre  = $_SESSION["nombre"]  ?? "";
$usuario = $_SESSION["usuario"] ?? "";
$rol     = $_SESSION["rol"]     ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Perfil</title>
  <link rel="stylesheet" href="../css/perfil.css" />
</head>
<body>
  <header class="topbar">
    <h1 class="topbar__title">Perfil</h1>
    <a href="./Admin.php" class="topbar__back">&lt; Volver</a>
  </header>

  <main class="perfil-container">
    <section class="perfil-card">
      <div class="perfil-avatar">
        <span><?= strtoupper(substr($nombre ?: $usuario, 0, 1)) ?></span>
      </div>
      <h2><?= htmlspecialchars($nombre ?: $usuario) ?></h2>
      <p>Rol: <strong><?= htmlspecialchars($rol) ?></strong></p>

      <!-- Aquí puedes poner horario, mesas asignadas, etc. -->
    </section>
  </main>
</body>
</html>
