// comandero.js
// Estado en memoria de la sesión del comandero
let mesas = [];
let productos = [];
let pedidosPorMesa = {}; // { [mesaId]: { mesaNombre, items:[{id, nombre, precio, cantidad}], total } }
let mesaActualId = null;

// Helpers de DOM
const $ = (sel) => document.querySelector(sel);
const $$ = (sel) => document.querySelectorAll(sel);

document.addEventListener('DOMContentLoaded', () => {
  // Botón salir
  const btnLogout = $('#btnLogout');
  if (btnLogout) {
    btnLogout.addEventListener('click', () => {
      // Ajusta la URL si tienes un logout.php
      window.location.href = '../index.php';
    });
  }

  // Cargar mesas y productos desde PHP
  cargarMesas();
  cargarProductos();

  // Search
  const searchInput = $('#searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', () => renderProductos());
  }

  // Limpiar pedido
  const btnClearPedido = $('#btnClearPedido');
  if (btnClearPedido) {
    btnClearPedido.addEventListener('click', () => {
      if (!mesaActualId) {
        alert('Selecciona una mesa primero.');
        return;
      }
      if (!pedidosPorMesa[mesaActualId] || pedidosPorMesa[mesaActualId].items.length === 0) {
        alert('El pedido está vacío.');
        return;
      }
      if (!confirm('¿Limpiar el pedido de esta mesa?')) return;
      pedidosPorMesa[mesaActualId].items = [];
      pedidosPorMesa[mesaActualId].total = 0;
      renderPedido();
      renderResumenMesas();
    });
  }

  // Enviar pedido
  const btnEnviarPedido = $('#btnEnviarPedido');
  if (btnEnviarPedido) {
    btnEnviarPedido.addEventListener('click', enviarPedidoActual);
  }
});

/* ========================
   CARGA DE DATOS
   ======================== */

function cargarMesas() {
  fetch('../php/api_mesas.php')
    .then((r) => r.json())
    .then((data) => {
      mesas = Array.isArray(data) ? data : [];
      poblarSelectMesas();
    })
    .catch((err) => {
      console.error('Error al cargar mesas:', err);
      alert('No se pudieron cargar las mesas (revisa api_mesas.php).');
    });
}

function cargarProductos(categoria = 'todos') {
  // IMPORTANTE: usar ruta relativa, no window.location.origin
  let url = '../php/api_productos.php';
  if (categoria !== 'todos') {
    url += '?categoria=' + encodeURIComponent(categoria);
  }

  fetch(url)
    .then((r) => r.json())
    .then((data) => {
      productos = Array.isArray(data) ? data : [];
      generarChipsCategorias();
      renderProductos();
    })
    .catch((err) => {
      console.error('Error al cargar productos:', err);
      alert('No se pudieron cargar los productos (revisa api_productos.php).');
    });
}


/* ========================
   MESAS
   ======================== */

function poblarSelectMesas() {
  const sel = $('#mesaSelect');
  const info = $('#mesaInfo');
  const pedidoMesaLabel = $('#pedidoMesaLabel');
  if (!sel) return;

  sel.innerHTML = '<option value="">Selecciona una mesa</option>';

  mesas.forEach((m) => {
    const opt = document.createElement('option');
    opt.value = m.id;
    opt.textContent = m.nombre;
    sel.appendChild(opt);
  });

  sel.addEventListener('change', () => {
    mesaActualId = sel.value || null;
    if (!mesaActualId) {
      if (info) info.textContent = 'Selecciona una mesa para empezar a tomar el pedido.';
      if (pedidoMesaLabel) pedidoMesaLabel.textContent = 'Sin mesa seleccionada';
      renderPedido(); // limpia
      return;
    }

    const mesa = mesas.find((x) => String(x.id) === String(mesaActualId));
    if (info && mesa) {
      info.textContent = `Capacidad: ${mesa.capacidad} • Ubicación: ${mesa.ubicacion}`;
    }
    if (pedidoMesaLabel && mesa) {
      pedidoMesaLabel.textContent = `Pedido de ${mesa.nombre}`;
    }

    if (!pedidosPorMesa[mesaActualId]) {
      pedidosPorMesa[mesaActualId] = {
        mesaNombre: mesa ? mesa.nombre : `Mesa ${mesaActualId}`,
        items: [],
        total: 0,
      };
    }

    renderPedido();
  });
}

/* ========================
   CATEGORÍAS Y PRODUCTOS
   ======================== */

function generarChipsCategorias() {
  const cont = $('#categoryChips');
  if (!cont) return;

  cont.innerHTML = '';

  // categoría "todos"
  const chipTodos = crearChipCategoria('todos', 'Todos');
  chipTodos.classList.add('chip--active');
  cont.appendChild(chipTodos);

  // categorías desde productos
  const slugsVistos = new Set();
  productos.forEach((p) => {
    if (!p.categoria_slug) return;
    if (slugsVistos.has(p.categoria_slug)) return;
    slugsVistos.add(p.categoria_slug);

    const nombreCat = p.categoria_nombre || p.categoria_slug;
    const chip = crearChipCategoria(p.categoria_slug, nombreCat);
    cont.appendChild(chip);
  });
}

function crearChipCategoria(slug, label) {
  const chip = document.createElement('button');
  chip.type = 'button';
  chip.className = 'chip';
  chip.dataset.slug = slug;
  chip.textContent = label;

  chip.addEventListener('click', () => {
    $$('#categoryChips .chip').forEach((c) => c.classList.remove('chip--active'));
    chip.classList.add('chip--active');
    renderProductos();
  });

  return chip;
}

function renderProductos() {
  const grid = $('#productsGrid');
  if (!grid) return;

  const searchInput = $('#searchInput');
  const texto = (searchInput?.value || '').toLowerCase().trim();

  const chipActivo = $('#categoryChips .chip--active');
  const slugActivo = chipActivo ? chipActivo.dataset.slug : 'todos';

  const filtrados = productos.filter((p) => {
    // Categoría
    if (slugActivo !== 'todos' && p.categoria_slug !== slugActivo) return false;
    // Búsqueda
    if (texto && !String(p.nombre).toLowerCase().includes(texto)) return false;
    return true;
  });

  grid.innerHTML = '';

  if (filtrados.length === 0) {
    const msg = document.createElement('p');
    msg.textContent = 'No hay productos que coincidan.';
    msg.style.padding = '8px 0';
    grid.appendChild(msg);
    return;
  }

  filtrados.forEach((p) => {
    const card = document.createElement('article');
    card.className = 'product-card';

    const precio = Number(p.precio || 0);

    card.innerHTML = `
      <h3 class="product-card__title">${escapeHtml(p.nombre)}</h3>
      <p class="product-card__category">${escapeHtml(p.categoria_nombre || '')}</p>
      <p class="product-card__price">$${precio.toFixed(2)}</p>
    `;

    const btnAdd = document.createElement('button');
    btnAdd.type = 'button';
    btnAdd.className = 'btn-primary btn-small';
    btnAdd.textContent = '+ Añadir';
    btnAdd.addEventListener('click', () => agregarAlPedido(p));

    card.appendChild(btnAdd);
    grid.appendChild(card);
  });
}

/* ========================
   PEDIDO DE LA MESA
   ======================== */

function agregarAlPedido(prod) {
  if (!mesaActualId) {
    alert('Selecciona una mesa primero.');
    return;
  }

  if (!pedidosPorMesa[mesaActualId]) {
    const mesa = mesas.find((x) => String(x.id) === String(mesaActualId));
    pedidosPorMesa[mesaActualId] = {
      mesaNombre: mesa ? mesa.nombre : `Mesa ${mesaActualId}`,
      items: [],
      total: 0,
    };
  }

  const pedido = pedidosPorMesa[mesaActualId];
  const precio = Number(prod.precio || 0);

  let item = pedido.items.find((i) => i.id === prod.id);
  if (!item) {
    item = {
      id: prod.id,
      nombre: prod.nombre,
      precio,
      cantidad: 0,
    };
    pedido.items.push(item);
  }
  item.cantidad += 1;

  recalcularTotal(mesaActualId);
  renderPedido();
  renderResumenMesas();
}

function recalcularTotal(mesaId) {
  const pedido = pedidosPorMesa[mesaId];
  if (!pedido) return;
  pedido.total = pedido.items.reduce(
    (acc, i) => acc + i.precio * i.cantidad,
    0
  );
}

function renderPedido() {
  const list = $('#pedidoList');
  const totalSpan = $('#pedidoTotal');

  if (!list || !totalSpan) return;

  list.innerHTML = '';

  if (!mesaActualId || !pedidosPorMesa[mesaActualId] || pedidosPorMesa[mesaActualId].items.length === 0) {
    const li = document.createElement('li');
    li.className = 'pedido-item pedido-item--empty';
    li.textContent = 'No hay productos en el pedido.';
    list.appendChild(li);
    totalSpan.textContent = '$0.00';
    return;
  }

  const pedido = pedidosPorMesa[mesaActualId];

  pedido.items.forEach((i) => {
    const li = document.createElement('li');
    li.className = 'pedido-item';

    const info = document.createElement('div');
    info.className = 'pedido-item__info';
    info.innerHTML = `
      <strong>${escapeHtml(i.nombre)}</strong>
      <span>$${i.precio.toFixed(2)} x ${i.cantidad}</span>
      <span>Subtotal: $${(i.precio * i.cantidad).toFixed(2)}</span>
    `;

    const actions = document.createElement('div');
    actions.className = 'pedido-item__actions';

    const btnMenos = document.createElement('button');
    btnMenos.type = 'button';
    btnMenos.textContent = '-';
    btnMenos.className = 'btn-secondary btn-icon';
    btnMenos.addEventListener('click', () => {
      i.cantidad -= 1;
      if (i.cantidad <= 0) {
        pedido.items = pedido.items.filter((x) => x.id !== i.id);
      }
      recalcularTotal(mesaActualId);
      renderPedido();
      renderResumenMesas();
    });

    const btnMas = document.createElement('button');
    btnMas.type = 'button';
    btnMas.textContent = '+';
    btnMas.className = 'btn-primary btn-icon';
    btnMas.addEventListener('click', () => {
      i.cantidad += 1;
      recalcularTotal(mesaActualId);
      renderPedido();
      renderResumenMesas();
    });

    const btnDel = document.createElement('button');
    btnDel.type = 'button';
    btnDel.textContent = 'X';
    btnDel.className = 'btn-danger btn-icon';
    btnDel.addEventListener('click', () => {
      pedido.items = pedido.items.filter((x) => x.id !== i.id);
      recalcularTotal(mesaActualId);
      renderPedido();
      renderResumenMesas();
    });

    actions.append(btnMenos, btnMas, btnDel);
    li.append(info, actions);
    list.appendChild(li);
  });

  totalSpan.textContent = `$${pedido.total.toFixed(2)}`;
}

/* ========================
   RESUMEN DE MESAS
   ======================== */

function renderResumenMesas() {
  const cont = $('#mesasResumen');
  if (!cont) return;

  cont.innerHTML = '';

  const mesasIds = Object.keys(pedidosPorMesa).filter(
    (id) => pedidosPorMesa[id].items.length > 0
  );

  if (mesasIds.length === 0) {
    const p = document.createElement('p');
    p.textContent = 'Aún no hay pedidos registrados en esta sesión.';
    cont.appendChild(p);
    return;
  }

  mesasIds.forEach((id) => {
    const pedido = pedidosPorMesa[id];

    const card = document.createElement('article');
    card.className = 'mesa-resumen-card';

    const titulo = document.createElement('h3');
    titulo.textContent = pedido.mesaNombre;
    titulo.style.margin = '0 0 4px';

    const total = document.createElement('p');
    total.style.margin = '0 0 4px';
    total.innerHTML = `<strong>Total:</strong> $${pedido.total.toFixed(2)}`;

    const lista = document.createElement('ul');
    lista.style.margin = '0';
    lista.style.paddingLeft = '16px';

    pedido.items.forEach((i) => {
      const li = document.createElement('li');
      li.textContent = `${i.cantidad} x ${i.nombre}`;
      lista.appendChild(li);
    });

    card.append(titulo, total, lista);
    cont.appendChild(card);
  });
}

/* ========================
   ENVIAR PEDIDO A PHP
   ======================== */

function enviarPedidoActual() {
  if (!mesaActualId) {
    alert('Selecciona una mesa primero.');
    return;
  }
  const pedido = pedidosPorMesa[mesaActualId];
  if (!pedido || pedido.items.length === 0) {
    alert('El pedido está vacío.');
    return;
  }

  fetch('../php/api_pedido_guardar.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      mesa_id: mesaActualId,
      items: pedido.items.map((i) => ({
        producto_id: i.id,
        cantidad: i.cantidad,
      })),
    }),
  })
    .then((r) => r.json())
    .then((resp) => {
      console.log('respuesta API pedido:', resp);

      if (resp && resp.ok) {
        alert('Pedido enviado correctamente.');

        // Vaciar pedido de la mesa
        pedido.items = [];
        pedido.total = 0;
        renderPedido();
        renderResumenMesas();
      } else {
        alert('No se pudo guardar el pedido.\n' + (resp?.error || ''));
      }
    })
    .catch((err) => {
      console.error('Error al enviar pedido:', err);
      alert('Ocurrió un error al enviar el pedido (revisa la consola).');
    });
}

/* ========================
   UTILIDAD
   ======================== */

function escapeHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
