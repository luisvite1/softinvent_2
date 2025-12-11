<?php
// html/EditarUsuario.php
require_once "../php/auth.php";
require_once "../php/config.php";

if (strtoupper($_SESSION["rol"] ?? "") !== "ADMIN") {
    header("Location: ./Admin.php");
    exit;
}

$id = intval($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id       = intval($_POST["id"] ?? 0);
    $nombre   = trim($_POST["nombre"] ?? "");
    $usuario  = trim($_POST["usuario"] ?? "");
    $rol      = trim($_POST["rol"] ?? "MESERO");
    $activo   = isset($_POST["activo"]) ? 1 : 0;
    $password = $_POST["password"] ?? "";

    if ($id > 0 && $nombre && $usuario) {
        if ($password !== "") {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare(
                "UPDATE usuarios
                 SET nombre_completo = ?, usuario = ?, password_hash = ?, rol = ?, activo = ?
                 WHERE id = ?"
            );
            $stmt->bind_param("ssssii", $nombre, $usuario, $hash, $rol, $activo, $id);
        } else {
            $stmt = $mysqli->prepare(
                "UPDATE usuarios
                 SET nombre_completo = ?, usuario = ?, rol = ?, activo = ?
                 WHERE id = ?"
            );
            $stmt->bind_param("sssii", $nombre, $usuario, $rol, $activo, $id);
        }
        $stmt->execute();
        $stmt->close();
        header("Location: ./Usuarios.php");
        exit;
    }
}

// Carga de datos para el formulario
if ($id <= 0) {
    header("Location: ./Usuarios.php");
    exit;
}
$stmt = $mysqli->prepare(
    "SELECT id, nombre_completo, usuario, rol, activo
     FROM usuarios
     WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$user) {
    header("Location: ./Usuarios.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar usuario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/registro.css">
</head>
<body>
  <main class="page">
    <section class="card">
      <h1 class="card__title">Editar usuario</h1>
      <p class="card__subtitle">Actualiza la información del usuario seleccionado.</p>

      <form method="POST" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

        <div class="field">
          <label for="nombre">Nombre completo</label>
          <input
            id="nombre"
            name="nombre"
            type="text"
            required
            value="<?= htmlspecialchars($user['nombre_completo']) ?>"
          >
        </div>

        <div class="field">
          <label for="usuario">Usuario</label>
          <input
            id="usuario"
            name="usuario"
            type="text"
            required
            value="<?= htmlspecialchars($user['usuario']) ?>"
          >
        </div>

        <div class="field">
          <label for="password">Nueva contraseña (opcional)</label>
          <input
            id="password"
            name="password"
            type="password"
            placeholder="Déjala en blanco para no cambiarla"
          >
        </div>

        <div class="field">
          <label for="rol">Rol</label>
          <select id="rol" name="rol" class="select-role" required>
            <option value="MESERO"    <?= $user["rol"] === "MESERO"    ? "selected" : "" ?>>Mesero</option>
            <option value="BARRA"     <?= $user["rol"] === "BARRA"     ? "selected" : "" ?>>Barra</option>
            <option value="COCINA"    <?= $user["rol"] === "COCINA"    ? "selected" : "" ?>>Cocina</option>
            <option value="SEGURIDAD" <?= $user["rol"] === "SEGURIDAD" ? "selected" : "" ?>>Seguridad</option>
            <option value="ADMIN"     <?= $user["rol"] === "ADMIN"     ? "selected" : "" ?>>Administrador</option>
          </select>
        </div>

        <div class="field">
          <label>
            <input type="checkbox" name="activo" value="1" <?= $user["activo"] ? "checked" : "" ?>>
            Usuario activo
          </label>
        </div>

        <button type="submit" class="btn-primary">Guardar cambios</button>
      </form>

      <p class="card__footnote">
        &lt; <a href="./Usuarios.php">Volver al listado</a>
      </p>
    </section>
  </main>
</body>
</html>
