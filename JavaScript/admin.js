// ==========================
// ADMIN.JS — navegación del panel
// ==========================

document.addEventListener("DOMContentLoaded", () => {
  console.log("Admin.js cargado ✅");

  setupMenu();
  setupAdminActions();
});

// ==========================
// MENÚ SUPERIOR (hamburguesa)
// ==========================
function setupMenu() {
  const btn  = document.getElementById('menuBtn');
  const menu = document.getElementById('menuDropdown');
  if (!btn || !menu) return;

  const closeMenu = () => {
    menu.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
  };

  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = menu.classList.toggle('open');
    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });

  document.addEventListener('click', (e) => {
    if (!menu.contains(e.target) && e.target !== btn) {
      closeMenu();
    }
  });

  menu.addEventListener('click', (e) => {
    const action = e.target.dataset.action;
    if (!action) return;

    switch (action) {
      case "perfil":
        window.location.href = "./Perfil.php";
        break;

      case "logout":
        // Cierre de sesión real en PHP
        window.location.href = "../php/logout.php";
        break;

      case "tyc":
        alert("Términos y condiciones (demo)");
        break;
    }
    closeMenu();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === "Escape") {
      closeMenu();
    }
  });
}

// ==========================
// BOTONES DE ACCIONES RÁPIDAS
// ==========================
function setupAdminActions() {
  const buttons = document.querySelectorAll(".admin-actions__btn");

  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const link = btn.dataset.link;
      if (link) {
        window.location.href = link;
      }
    });
  });
}
