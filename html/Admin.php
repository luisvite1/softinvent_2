<?php
// html/Admin.php
require_once "../php/auth.php";

$nombre = $_SESSION["nombre_completo"] ?? ($_SESSION["usuario"] ?? "Administrador");
$usuario = $_SESSION["usuario"] ?? "";
$rol     = strtoupper($_SESSION["rol"] ?? "ADMIN");
$letra   = mb_strtoupper(mb_substr($nombre, 0, 1, "UTF-8"), "UTF-8");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Panel administrador</title>
  <link rel="stylesheet" href="../css/admin.css" />
</head>
<body>
  <!-- TOPBAR -->
  <header class="topbar">
    <div class="topbar__left">
      <h1 class="topbar__title">Administrador</h1>
      <p class="topbar__subtitle">Panel principal de SOFTINVENT</p>
    </div>

    <div class="topbar__right">
      <div class="user-pill">
        <span class="user-pill__avatar"><?= htmlspecialchars($letra) ?></span>
        <div class="user-pill__info">
          <span class="user-pill__name"><?= htmlspecialchars($nombre) ?></span>
          <span class="user-pill__role"><?= htmlspecialchars($rol) ?></span>
        </div>
      </div>

      <!-- Botón menú hamburguesa (lo usa admin.js) -->
      <button id="menuBtn"
              class="topbar__menu-btn"
              aria-haspopup="true"
              aria-expanded="false"
              aria-controls="menuDropdown"
              aria-label="Abrir menú">
        <span></span><span></span><span></span>
      </button>

      <!-- Menú desplegable (Perfil / Logout / TyC) -->
      <nav id="menuDropdown" class="menu" role="menu" aria-label="Menú de usuario">
        <button class="menu__item" role="menuitem" data-action="perfil">Perfil</button>
        <button class="menu__item" role="menuitem" data-action="logout">Cerrar sesión</button>
        <hr class="menu__divider" />
        <button class="menu__item" role="menuitem" data-action="tyc">Términos y condiciones</button>
      </nav>
    </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="admin-page">
    <!-- Bienvenida -->
    <section class="admin-summary">
      <h2>Hola, <?= htmlspecialchars($nombre) ?> 👋</h2>
      <p>
        Desde aquí puedes gestionar <strong>usuarios</strong> y
        <strong>mesas</strong> del sistema de comandero.
      </p>
    </section>

    <!-- Accesos rápidos -->
    <section class="admin-section">
      <h3 class="admin-section__title">Accesos rápidos</h3>

      <div class="quick-grid">
        <!-- Perfil -->
        <a href="./Perfil.php" class="quick-card quick-card--perfil">
          <div class="quick-card__icon">👤</div>
          <h4 class="quick-card__title">Ver perfil</h4>
          <p class="quick-card__text">
            Consulta tu información, rol y estado en el sistema.
          </p>
        </a>

        <!-- Usuarios -->
        <a href="./Usuarios.php" class="quick-card quick-card--usuarios">
          <div class="quick-card__icon">👥</div>
          <h4 class="quick-card__title">Administrar usuarios</h4>
          <p class="quick-card__text">
            Revisa, edita o elimina cuentas registradas.
          </p>
        </a>

        <!-- Registrar usuario -->
        <a href="./Registrar.php" class="quick-card quick-card--registro">
          <div class="quick-card__icon">➕</div>
          <h4 class="quick-card__title">Registrar usuario</h4>
          <p class="quick-card__text">
            Crea nuevas cuentas para meseros, barra, cocina o seguridad.
          </p>
        </a>

        <!-- Control de mesas -->
        <a href="./ControlMesas.php" class="quick-card quick-card--mesas">
          <div class="quick-card__icon">🍽️</div>
          <h4 class="quick-card__title">Control de mesas</h4>
          <p class="quick-card__text">
            Visualiza el estado general de las mesas registradas.
          </p>
        </a>
      </div>
    </section>

    <!-- Estado rápido (placeholder para futuro) -->
    <section class="admin-section admin-section--secondary">
      <h3 class="admin-section__title">Resumen rápido</h3>
      <div class="summary-grid">
        <div class="summary-card">
          <span class="summary-card__label">Usuarios activos</span>
          <span class="summary-card__value">Próximamente</span>
        </div>
        <div class="summary-card">
          <span class="summary-card__label">Mesas registradas</span>
          <span class="summary-card__value">Próximamente</span>
        </div>
        <div class="summary-card">
          <span class="summary-card__label">Último acceso</span>
          <span class="summary-card__value"><?= htmlspecialchars($usuario) ?></span>
        </div>
      </div>
    </section>
  </main>

  <script src="../JavaScript/admin.js"></script>
</body>
</html>
