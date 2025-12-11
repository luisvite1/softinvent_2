
function initProfile(){
  // Datos demo (podrías traerlos de tu API)
  const user = {
    nombre: localStorage.getItem('mesero_user') || 'Administrador',
    rol: 'ADMIN',
    mesas: [1,2,3,4,5,6],
    // 0=Lunes ... 6=Domingo
    schedule: JSON.parse(localStorage.getItem('schedule') || '[0,0,0,0,0,0,0]'),
    selectedDay: parseInt(localStorage.getItem('selectedDay') || '2', 10) // Miércoles como en la captura
  };

  // UI básica
  document.getElementById('displayName').textContent = user.nombre;
  document.getElementById('role').textContent = user.rol;
  document.getElementById('avatar').textContent = (user.nombre[0] || 'A').toUpperCase();
  document.getElementById('mesasAsignadas').textContent = `Mesas asignadas: ${user.mesas.join(', ')}`;

  // Render de semana
  renderWeek(user);

  // Navegación / acciones
  document.getElementById('backBtn').addEventListener('click', () => {
    window.location.href = './Admin.php';
  });

  document.getElementById('btnRegistrar').addEventListener('click', () => {
    window.location.href = './Registrar.html';
  });
  document.getElementById('btnAdminUsuarios').addEventListener('click', () => {
    window.location.href = './Usuarios.html';
  });
  document.getElementById('btnControlMesas').addEventListener('click', () => {
   window.location.href = './ControlMesas.html';
  });

  // Cerrar sesión en todos los dispositivos
  document.getElementById('btnLogoutAll').addEventListener('click', () => {
    localStorage.clear(); // limpia todo (incluye recordatorios, schedule, token, etc.)
    window.location.href = '../index.php';
  });
}

function renderWeek(user){
  const weekNames = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
  const week = document.getElementById('weekList');
  week.innerHTML = '';

  weekNames.forEach((name, index) => {
    const li = document.createElement('li');
    li.className = 'day' + (index === user.selectedDay ? ' selected' : '');
    li.innerHTML = `
      <span class="day__name">${name}</span>
      <button class="day__state" data-day="${index}">${user.schedule[index] ? 'ON' : 'OFF'}</button>
    `;

    // Cambiar ON/OFF
    li.querySelector('.day__state').addEventListener('click', (e) => {
      const d = parseInt(e.currentTarget.dataset.day, 10);
      user.schedule[d] = user.schedule[d] ? 0 : 1;
      localStorage.setItem('schedule', JSON.stringify(user.schedule));
      e.currentTarget.textContent = user.schedule[d] ? 'ON' : 'OFF';
    });

    // Seleccionar día (resalte verde como en la captura)
    li.addEventListener('click', (e) => {
      if (e.target.classList.contains('day__state')) return; // evita doble toggle
      user.selectedDay = index;
      localStorage.setItem('selectedDay', String(index));
      [...week.children].forEach(x => x.classList.remove('selected'));
      li.classList.add('selected');
    });

    week.appendChild(li);
  });
}
