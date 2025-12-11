<?php
require_once "../php/auth.php";
require_once "../php/config.php";

// Leemos todos los usuarios
$sql = "SELECT id, nombre_completo, usuario, rol, activo, creado_en FROM usuarios ORDER BY id";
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

  <main class="usuarios-container">
    <table class="usuarios-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre completo</th>
          <th>Usuario</th>
          <th>Rol</th>
          <th>Activo</th>
          <th>Creado en</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
              <td><?= htmlspecialchars($row['usuario']) ?></td>
              <td><?= htmlspecialchars($row['rol']) ?></td>
              <td><?= $row['activo'] ? 'Sí' : 'No' ?></td>
              <td><?= htmlspecialchars($row['creado_en']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6">No hay usuarios registrados.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
