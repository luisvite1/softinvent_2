// JavaScript/controlmesas.js

document.addEventListener('DOMContentLoaded', () => {
  // Botón volver
  const backBtn = document.getElementById('backBtn');
  if (backBtn) {
    backBtn.addEventListener('click', () => {
      window.location.href = './Admin.php';
    });
  }

  const form = document.getElementById('mesaForm');
  const nombre = document.getElementById('nombreMesa');
  const capacidad = document.getElementById('capacidadMesa');
  const ubicacion = document.getElementById('ubicacionMesa');

  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      // Validaciones básicas
      if (!nombre.value.trim() || !capacidad.value.trim() || !ubicacion.value.trim()) {
        alert('Completa todos los campos.');
        return;
      }

      const cap = parseInt(capacidad.value, 10);
      if (isNaN(cap) || cap <= 0) {
        alert('La capacidad debe ser un número mayor a 0.');
        return;
      }

      try {
        await guardarMesa({
          nombre: nombre.value.trim(),
          capacidad: cap,
          ubicacion: ubicacion.value.trim()
        });

        form.reset();
        await cargarMesas();
      } catch (err) {
        console.error(err);
        alert('Error al guardar la mesa.');
      }
    });
  }

  // Cargar listado al entrar
  cargarMesas();
});

/**
 * Carga las mesas desde la API y las muestra.
 */
async function cargarMesas() {
  const contenedor = document.getElementById('mesasList');
  if (!contenedor) return;

  contenedor.innerHTML = 'Cargando mesas...';

  try {
    const res = await fetch('../php/api_mesas.php');
    if (!res.ok) throw new Error('Respuesta no OK de la API');

    const mesas = await res.json();
    renderMesas(mesas);
  } catch (err) {
    console.error(err);
    contenedor.innerHTML = '<p>Error al cargar mesas.</p>';
  }
}

/**
 * Envía la nueva mesa a PHP para guardarla en la BD.
 */
async function guardarMesa({ nombre, capacidad, ubicacion }) {
  const formData = new FormData();
  formData.append('nombre', nombre);
  formData.append('capacidad', capacidad);
  formData.append('ubicacion', ubicacion);

  const res = await fetch('../php/mesas_guardar.php', {
    method: 'POST',
    body: formData
  });

  if (!res.ok) {
    throw new Error('Error HTTP al guardar mesa');
  }

  const data = await res.json();
  if (!data.ok) {
    throw new Error(data.mensaje || 'Error al guardar mesa en BD');
  }
}

/**
 * Llama a mesas_eliminar.php y luego recarga el listado.
 */
async function eliminarMesa(id) {
  if (!confirm('¿Eliminar esta mesa?')) return;

  try {
    const res = await fetch(`../php/mesas_eliminar.php?id=${encodeURIComponent(id)}`);
    if (!res.ok) throw new Error('Error HTTP al eliminar.');

    const data = await res.json();
    if (!data.ok) {
      alert(data.mensaje || 'No se pudo eliminar la mesa.');
      return;
    }

    await cargarMesas();
  } catch (err) {
    console.error(err);
    alert('Error al eliminar la mesa.');
  }
}

/**
 * Pinta las mesas en la vista.
 * @param {Array} mesas
 */
function renderMesas(mesas) {
  const cont = document.getElementById('mesasList');
  if (!cont) return;

  cont.innerHTML = '';

  if (!mesas || mesas.length === 0) {
    cont.innerHTML = '<p>No hay mesas registradas.</p>';
    return;
  }

  mesas.forEach((m, index) => {
    const item = document.createElement('article');
    item.className = 'mesa-item';

    const info = document.createElement('div');
    info.className = 'mesa-info';
    info.innerHTML = `
      <p><strong>${index + 1} - ${m.nombre}</strong></p>
      <p>Capacidad: ${m.capacidad} personas</p>
      <p>Ubicación: ${m.ubicacion}</p>
      <p>Estado: ${m.estado}</p>
    `;

    const btn = document.createElement('button');
    btn.textContent = 'Eliminar';
    btn.className = 'btn-delete';

    // Solo permitir eliminar si está LIBRE
    const puedeEliminar = (m.estado === 'LIBRE');
    if (!puedeEliminar) {
      btn.classList.add('disabled');
      btn.disabled = true;
    } else {
      btn.addEventListener('click', () => eliminarMesa(m.id));
    }

    item.append(info, btn);
    cont.appendChild(item);
  });
}
