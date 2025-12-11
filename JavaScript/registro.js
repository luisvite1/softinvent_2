// JavaScript/registro.js
// Solo maneja el dropdown de rol y una validación mínima.

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registerForm');

  const toggle = document.getElementById('roleToggle');
  const menu = document.getElementById('roleMenu');
  const roleLabel = document.getElementById('roleLabel');
  const rolHidden = document.getElementById('rol');
  const errRol = document.getElementById('errRol');

  // Abrir/cerrar menú de roles
  toggle.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.classList.toggle('show');
  });

  // Seleccionar rol
  menu.querySelectorAll('li').forEach(li => {
    li.addEventListener('click', () => {
      const role = li.dataset.role;
      rolHidden.value = role;
      roleLabel.textContent = li.textContent;
      errRol.textContent = '';
      menu.classList.remove('show');
    });
  });

  // Cerrar menú al hacer clic fuera
  document.addEventListener('click', () => {
    menu.classList.remove('show');
  });

  // 🔴 IMPORTANTE:
  // NO usamos alert ni "Usuario registrado correctamente (demo)"
  // NO usamos e.preventDefault() salvo si falta el rol

  form.addEventListener('submit', (e) => {
    if (!rolHidden.value) {
      e.preventDefault();              // solo bloquea si NO escogió rol
      errRol.textContent = 'Selecciona un rol.';
    }
    // Si sí hay rol, el formulario se envía normal a ../php/register.php
  });
});
