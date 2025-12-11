// JavaScript/java.js
// - Mostrar/ocultar contraseña en login
// - Manejar dropdown de rol en login

document.addEventListener('DOMContentLoaded', () => {
  // === Toggle contraseña ===
  const passwordInput = document.getElementById('password');
  const toggleBtn = document.querySelector('.toggle-password');

  if (passwordInput && toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
    });
  }

  // === Dropdown de rol (login) ===
  const roleDropdown = document.getElementById('roleDropdown');
  const roleToggle   = document.getElementById('roleToggle');
  const roleMenu     = document.getElementById('roleMenu');
  const roleLabel    = document.getElementById('roleLabel');
  const rolHidden    = document.getElementById('rol');
  const errRol       = document.getElementById('errRol');
  const loginForm    = document.getElementById('loginForm');

  // Solo configuramos si todos los elementos existen
  if (roleDropdown && roleToggle && roleMenu && roleLabel && rolHidden && loginForm) {

    // Abrir / cerrar menú
    roleToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      roleMenu.classList.toggle('show');
    });

    // Seleccionar rol
    roleMenu.querySelectorAll('li').forEach(li => {
      li.addEventListener('click', () => {
        const role = li.dataset.role;
        rolHidden.value = role;         // valor que se envía al PHP
        roleLabel.textContent = li.textContent;
        errRol.textContent = '';
        roleMenu.classList.remove('show');
      });
    });

    // Cerrar al hacer clic fuera
    document.addEventListener('click', () => {
      roleMenu.classList.remove('show');
    });

    // Validar que haya rol antes de enviar
    loginForm.addEventListener('submit', (e) => {
      if (!rolHidden.value) {
        e.preventDefault();
        errRol.textContent = 'Selecciona un rol.';
      }
    });
  }
});
