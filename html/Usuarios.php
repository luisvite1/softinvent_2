<?php
// html/Usuarios.php
require_once "../php/auth.php";
require_once "../php/config.php";

// Solo ADMIN
if (strtoupper($_SESSION["rol"] ?? "") !== "ADMIN") {
    header("Location: ./Admin.php");
    exit;
}

$sql = "SELECT id, nombre_completo, usuario, rol, activo, creado_en
        FROM usuarios
        ORDER BY id";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Usuarios registrados</title>
  <link rel="stylesheet" href="../css/usuarios.css">
</head>
<body>
  <header class="topbar">
    <h1 class="topbar__title">Usuarios registrados</h1>
    <a href="./Admin.php" class="topbar__back">&lt; Volver</a>
  </header>

  <main class="usuarios-page">
    <p class="usuarios-page__subtitle">
      Lista de usuarios del sistema. Desde aquí puedes editar o eliminar cuentas.
    </p>

    <section class="users-grid" aria-label="Listado de usuarios">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <?php
            $rol = strtoupper($row["rol"]);
            $rolClass = "rol--default";
            if ($rol === "ADMIN")   $rolClass = "rol--admin";
            if ($rol === "MESERO")  $rolClass = "rol--mesero";
            if ($rol === "BARRA")   $rolClass = "rol--barra";
            if ($rol === "COCINA")  $rolClass = "rol--cocina";
            if ($rol === "SEGURIDAD") $rolClass = "rol--seguridad";
          ?>
          <article class="user-card">
            <div class="user-card__header">
              <div>
                <h2 class="user-card__title">
                  <?= htmlspecialchars($row["nombre_completo"]) ?>
                </h2>
                <p class="user-card__subtitle">
                  Usuario: <strong><?= htmlspecialchars($row["usuario"]) ?></strong>
                </p>
              </div>
              <span class="user-card__badge <?= $rolClass ?>">
                <?= htmlspecialchars($rol) ?>
              </span>
            </div>

            <dl class="user-card__body">
              <div class="user-card__row">
                <dt>ID</dt>
                <dd><?= htmlspecialchars($row["id"]) ?></dd>
              </div>
              <div class="user-card__row">
                <dt>Activo</dt>
                <dd><?= $row["activo"] ? "Sí" : "No" ?></dd>
              </div>
              <div class="user-card__row">
                <dt>Creado en</dt>
                <dd><?= htmlspecialchars($row["creado_en"]) ?></dd>
              </div>
            </dl>

            <div class="user-card__actions">
              <a href="./EditarUsuario.php?id=<?= $row["id"] ?>" class="btn btn-primary">
                Editar
              </a>

              <form
                method="POST"
                action="../php/eliminar_usuario.php"
                onsubmit="return confirm('¿Eliminar al usuario &quot;<?= htmlspecialchars($row["usuario"]) ?>&quot;?');"
              >
                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                <button type="submit" class="btn btn-danger">
                  Eliminar
                </button>
              </form>
            </div>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="usuarios-empty">No hay usuarios registrados.</p>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
