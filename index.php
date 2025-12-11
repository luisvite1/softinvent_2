<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Acceso comandero</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- reutilizamos tus estilos del registro -->
  <link rel="stylesheet" href="css/registro.css" />

  <style>
    .field--password {
      position: relative;
    }

    .field--password input {
      padding-right: 38px;
    }

    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      cursor: pointer;
      font-size: 16px;
      padding: 0;
    }

    .remember {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      color: #555;
      margin-top: 4px;
    }

    .card__footnote {
      margin-top: 14px;
      font-size: 12px;
      text-align: center;
      color: #6b7280;
    }
    .card__footnote a {
      color: #3f4f8c;
      font-weight: 600;
      text-decoration: none;
    }
    .card__footnote a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <main class="page">
    <section class="card">
      <h1 class="card__title">Acceso comandero</h1>
      <p class="card__subtitle">Inicia sesión para ver las mesas</p>

      <!-- FORMULARIO LOGIN -->
      <form
        id="loginForm"
        class="form"
        method="POST"
        action="php/login.php"
        autocomplete="off"
      >
        <!-- Usuario -->
        <div class="field">
          <label for="usuario">Usuario</label>
          <input
            id="usuario"
            name="usuario"
            type="text"
            placeholder="Usuario"
            autocomplete="username"
            required
          />
        </div>

        <!-- Contraseña -->
        <div class="field field--password">
          <label for="password">Contraseña</label>
          <input
            id="password"
            name="password"
            type="password"
            placeholder="Contraseña"
            autocomplete="current-password"
            required
          />
          <button
            type="button"
            class="toggle-password"
            aria-label="Mostrar u ocultar contraseña"
            aria-controls="password"
          >
            👁️
          </button>
        </div>

        <!-- Recordar (visual solamente por ahora) -->
        <label class="remember">
          <input id="remember" type="checkbox" />
          <span>Recordar mesero</span>
        </label>

        <!-- Botón de entrar -->
        <button class="btn-primary" type="submit">Entrar</button>

        <p class="card__footnote">
          ¿No tienes cuenta?
          <a href="html/registro.html">Crear cuenta</a>
        </p>
      </form>
    </section>
  </main>

  <!-- JS solo para ojito -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const passwordInput = document.getElementById('password');
      const toggleBtn = document.querySelector('.toggle-password');

      if (passwordInput && toggleBtn) {
        toggleBtn.addEventListener('click', () => {
          const isPassword = passwordInput.type === 'password';
          passwordInput.type = isPassword ? 'text' : 'password';
        });
      }
    });
  </script>
</body>
</html>
