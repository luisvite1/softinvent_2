

const LS_KEY = 'users';

function initSeed(){
  // Si no hay usuarios, crea 3 de ejemplo
  let users = JSON.parse(localStorage.getItem(LS_KEY) || '[]');
  if (users.length === 0) {
    users = [
      { id: cryptoRandom(), nombre: 'Administrador', usuario: 'admin', password: 'admin123', rol: 'ADMIN' },
      { id: cryptoRandom(), nombre: 'Ángel Meneses', usuario: 'angel', password: '123456', rol: 'MESERO' },
      { id: cryptoRandom(), nombre: 'Juan Pérez', usuario: 'juan', password: '123456', rol: 'BARTENDER' },
    ];
    localStorage.setItem(LS_KEY, JSON.stringify(users));
  }
}

function cryptoRandom(){
  return Date.now().toString(36) + Math.random().toString(36).slice(2,8);
}

function getUsers(){
  return JSON.parse(localStorage.getItem(LS_KEY) || '[]');
}
function setUsers(arr){
  localStorage.setItem(LS_KEY, JSON.stringify(arr));
}

// ---------- UI ----------
function bindUI(){
  

  // Modal eventos
  document.getElementById('btnCancelEdit').addEventListener('click', closeModal);
  document.getElementById('editForm').addEventListener('submit', onSubmitEdit);

  // chips de rol dentro del modal
  document.querySelectorAll('.chip').forEach(chip => {
    chip.addEventListener('click', () => {
      document.querySelectorAll('.chip').forEach(c => c.classList.remove('chip--active'));
      chip.classList.add('chip--active');
    });
  });
}

function renderUsers(){
  const list = document.getElementById('usersList');
  list.innerHTML = '';

  const users = getUsers();

  users.forEach(u => {
    const li = document.createElement('li');
    li.className = 'item';

    const meta = document.createElement('div');
    meta.className = 'item__meta';
    meta.innerHTML = `
      <p class="item__title">${u.usuario} - ${u.nombre} <span style="color:#3f4f8c">(${u.rol})</span></p>
      <p class="item__subtitle">ID: ${u.id}</p>
    `;

    const actions = document.createElement('div');
    actions.className = 'row-actions';
    const btnEdit = mkBtn('Editar', ['btn','btn-primary','btn-small']);
    const btnDel  = mkBtn('Eliminar', ['btn','btn-danger','btn-small']);

    btnEdit.addEventListener('click', () => openEdit(u.id));
    btnDel.addEventListener('click', () => removeUser(u.id));

    actions.append(btnEdit, btnDel);
    li.append(meta, actions);
    list.appendChild(li);
  });
}

function mkBtn(text, classes = []){
  const b = document.createElement('button');
  b.textContent = text;
  b.className = classes.join(' ');
  return b;
}

// ---------- Eliminar ----------
function removeUser(id){
  const users = getUsers();
  const u = users.find(x => x.id === id);
  if (!u) return;

  // Evitar que el usuario actual se elimine a sí mismo (si lo tienes guardado)
  const current = localStorage.getItem('mesero_user');
  if (current && u.usuario.toLowerCase() === current.toLowerCase()) {
    alert('No puedes eliminar la sesión actual.');
    return;
  }

  if (!confirm(`¿Eliminar al usuario "${u.usuario}"? Esta acción no se puede deshacer.`)) return;

  const next = users.filter(x => x.id !== id);
  setUsers(next);
  renderUsers();
}

// ---------- Editar ----------
function openEdit(id){
  const users = getUsers();
  const u = users.find(x => x.id === id);
  if (!u) return;

  // set valores en modal
  qs('#editId').value = u.id;
  qs('#editNombre').value = u.nombre;
  qs('#editUsuario').value = u.usuario;
  qs('#editPassword').value = '';

  // chips rol
  document.querySelectorAll('.chip').forEach(c => {
    c.classList.toggle('chip--active', c.dataset.rol === u.rol);
  });

  openModal();
}

function onSubmitEdit(e){
  e.preventDefault();
  const id = qs('#editId').value;
  const nombre = qs('#editNombre').value.trim();
  const usuario = qs('#editUsuario').value.trim();
  const newPass = qs('#editPassword').value;
  const rol = document.querySelector('.chip.chip--active')?.dataset?.rol || 'MESERO';

  if (!nombre || !usuario) return;

  const users = getUsers();
  const idx = users.findIndex(x => x.id === id);
  if (idx === -1) return;

  // evitar duplicar username
  const exists = users.some((x,i) => i !== idx && x.usuario.toLowerCase() === usuario.toLowerCase());
  if (exists) { alert('Ese nombre de usuario ya existe.'); return; }

  users[idx].nombre = nombre;
  users[idx].usuario = usuario;
  users[idx].rol = rol;
  if (newPass.trim().length >= 6) users[idx].password = newPass;

  setUsers(users);
  closeModal();
  renderUsers();
}

// ---------- Modal helpers ----------
function openModal(){
  const m = qs('#editModal');
  m.classList.add('show');
  m.setAttribute('aria-hidden','false');
}
function closeModal(){
  const m = qs('#editModal');
  m.classList.remove('show');
  m.setAttribute('aria-hidden','true');
}
function qs(sel){ return document.querySelector(sel); }
