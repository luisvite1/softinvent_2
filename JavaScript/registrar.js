document.addEventListener('DOMContentLoaded', () => {
  // Guardia: requiere sesión
  

  const backBtn = document.getElementById('backBtn');
  backBtn.addEventListener('click', () => window.location.href = './Perfil.html');

  // Selección de rol (chips)
  let rolSeleccionado = 'MESERO';
  const chips = document.querySelectorAll('.chip');
  const errRol = document.getElementById('errRol');

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => { c.classList.remove('chip--active'); c.setAttribute('aria-selected','false'); });
      chip.classList.add('chip--active');
      chip.setAttribute('aria-selected', 'true');
      rolSeleccionado = chip.dataset.rol;
      errRol.textContent = '';
    });
  });

  // Form
  const form = document.getElementById('regForm');
  const nombre = document.getElementById('nombre');
  const usuario = document.getElementById('usuario');
  const password = document.getElementById('password');

  const errNombre = document.getElementById('errNombre');
  const errUsuario = document.getElementById('errUsuario');
  const errPassword = document.getElementById('errPassword');

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    // Reset errores
    [errNombre, errUsuario, errPassword, errRol].forEach(el => el.textContent = '');

    // Validaciones
    let ok = true;
    if (!nombre.value.trim()) { errNombre.textContent = 'Ingresa el nombre completo.'; ok = false; }
    if (!usuario.value.trim()) { errUsuario.textContent = 'Ingresa un usuario.'; ok = false; }
    if (!password.value.trim()) { errPassword.textContent = 'Ingresa una contraseña.'; ok = false; }
    if (password.value && password.value.length < 6) { errPassword.textContent = 'Mínimo 6 caracteres.'; ok = false; }
    if (!rolSeleccionado) { errRol.textContent = 'Selecciona un rol.'; ok = false; }

    // Username único (en localStorage)
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    if (usuario.value && users.some(u => u.usuario.toLowerCase() === usuario.value.trim().toLowerCase())) {
      errUsuario.textContent = 'Ese usuario ya existe.';
      ok = false;
    }

    if (!ok) return;

    // Guardar usuario (DEMO en localStorage)
    const newUser = {
      id: Date.now(),
      nombre: nombre.value.trim(),
      usuario: usuario.value.trim(),
      password: password.value,          // en producción: NUNCA plano
      rol: rolSeleccionado
    };
    users.push(newUser);
    localStorage.setItem('users', JSON.stringify(users));

    alert('✅ Usuario registrado correctamente.');
    // limpiar y regresar a Perfil
    form.reset();
    rolSeleccionado = 'MESERO';
    chips.forEach(c => c.classList.remove('chip--active'));
    document.querySelector('.chip[data-rol="MESERO"]').classList.add('chip--active');
    setTimeout(() => window.location.href = './Perfil.html', 300);
  });
});
