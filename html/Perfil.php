<?php
// html/Perfil.php
require_once "../php/auth.php";

// Datos básicos desde la sesión
$nombre = $_SESSION["nombre_completo"] ?? ($_SESSION["usuario"] ?? "Usuario");
$usuario = $_SESSION["usuario"] ?? "";
$rol     = strtoupper($_SESSION["rol"] ?? "MESERO");

// Inicial para el avatar
$letra = mb_strtoupper(mb_substr($nombre, 0, 1, "UTF-8"), "UTF-8");

// A dónde volver
$backUrl = ($rol === "ADMIN") ? "./Admin.php" : "./Comandero.html";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/perfil.css">
</head>
<body>
  <main class="perfil-page">
    <a href="<?= $backUrl ?>" class="perfil-back">&lt; Volver al panel</a>

    <section class="perfil-card">
      <!-- Avatar -->
      <div class="perfil-avatar">
        <span><?= htmlspecialchars($letra) ?></span>
      </div>

      <!-- Nombre y rol -->
      <h1 class="perfil-name"><?= htmlspecialchars($nombre) ?></h1>
      <p class="perfil-username">@<?= htmlspecialchars($usuario) ?></p>

      <span class="rol-badge rol-<?= strtolower($rol) ?>">
        <?= htmlspecialchars($rol) ?>
      </span>

      <!-- Info rápida -->
      <div class="perfil-info">
        <div class="perfil-info-item">
          <h2>Horario semanal</h2>
          <p>Aún no configurado</p>
        </div>
        <div class="perfil-info-item">
          <h2>Mesas asignadas</h2>
          <p>Próximamente</p>
        </div>
        <div class="perfil-info-item">
          <h2>Estado</h2>
          <p>Activo en el sistema</p>
        </div>
      </div>

      <button
        type="button"
        class="perfil-button"
        onclick="window.location.href='<?= $backUrl ?>'"
      >
        Volver al panel
      </button>
    </section>
  </main>
</body>
</html>
