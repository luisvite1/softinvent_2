<?php
require_once "../php/auth.php";

// Solo permitir que ADMIN entre aquí
if (strtoupper($_SESSION["rol"] ?? "") !== "ADMIN") {
    header("Location: ./Admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar usuario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/registro.css">
</head>
<body>
  <main class="page">
    <section class="card">
      <h1 class="card__title">Registrar usuario</h1>
      <p class="card__subtitle">Crea una cuenta para el sistema</p>

      <!-- Este form usa el mismo register.php que ya tienes -->
      <form 
        id="registerForm" 
        class="form" 
        autocomplete="off" 
        method="POST" 
        action="../php/register.php"
      >
        <div class="field">
          <label for="nombre">Nombre completo</label>
          <input id="nombre" name="nombre" type="text" placeholder="Nombre completo" required>
        </div>

        <div class="field">
          <label for="usuario">Usuario</label>
          <input id="usuario" name="usuario" type="text" placeholder="Usuario" required>
        </div>

        <div class="field">
          <label for="password">Contraseña</label>
          <input id="password" name="password" type="password" placeholder="Contraseña" required>
        </div>

        <div class="field">
          <label for="rol">Rol</label>
          <select id="rol" name="rol" required>
            <option value="">Selecciona un rol</option>
            <option value="ADMIN">Admin</option>
            <option value="MESERO">Mesero</option>
            <option value="BARRA">Barra</option>
            <option value="SEGURIDAD">Seguridad</option>
            <option value="COCINA">Cocina</option>
          </select>
        </div>

        <button type="submit" class="btn-primary">Guardar usuario</button>
      </form>

      <p class="card__footnote">
        <a href="Admin.php">&lt; Volver al panel</a>
      </p>
    </section>
  </main>
</body>
</html>
