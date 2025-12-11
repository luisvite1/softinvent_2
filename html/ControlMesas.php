<?php
require_once "../php/config.php";

// ==============================
// 1) Preparar datos para la vista
// ==============================

// Siempre definimos la variable
$mesaEditar = null;

// Leer parámetro de edición (?id=...)
$idParam = null;
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $idParam = (int) $_GET['id'];
}

// Si viene un id válido, cargamos esa mesa para edición
if ($idParam) {
    $sql  = "SELECT id, nombre, capacidad, ubicacion, estado
             FROM mesas
             WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $idParam);
    $stmt->execute();
    $res  = $stmt->get_result();
    $mesaEditar = $res->fetch_assoc() ?: null;  // si no existe, se queda null
    $stmt->close();
}

// Cargar TODAS las mesas para el listado
$mesas   = [];
$sqlMesas = "SELECT id, nombre, capacidad, ubicacion, estado
             FROM mesas
             ORDER BY id";
$resMesas = $mysqli->query($sqlMesas);
if ($resMesas) {
    while ($row = $resMesas->fetch_assoc()) {
        $mesas[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Control de mesas</title>
  <link rel="stylesheet" href="../css/controlmesas.css">
</head>
<body>
  <main class="page">
    <a href="Admin.php" class="link-back">&lt; Volver</a>

    <h1 class="page__title">Control de mesas</h1>
    <p class="page__subtitle">Vista general de las mesas registradas en el sistema.</p>

    <!-- =============== FORMULARIO CREAR / EDITAR =============== -->
    <?php $esEdicion = $mesaEditar !== null; ?>
    <section class="card form-card">
      <h2 class="card__title">
        <?= $esEdicion ? "Editar mesa #".htmlspecialchars($mesaEditar['id']) : "Registrar nueva mesa" ?>
      </h2>

      <form class="form" method="POST" action="../php/mesas_guardar.php">
        <!-- Siempre mandar id (0 si es nueva) -->
        <input type="hidden" name="id" value="<?= $mesaEditar['id'] ?? 0 ?>">

        <div class="form__row">
          <label class="field-label" for="nombre">Nombre de mesa</label>
          <input
            id="nombre"
            name="nombre"
            type="text"
            required
            value="<?= htmlspecialchars($mesaEditar['nombre'] ?? '') ?>"
          >
        </div>

        <div class="form__row">
          <label class="field-label" for="capacidad">Capacidad (personas)</label>
          <input
            id="capacidad"
            name="capacidad"
            type="number"
            min="1"
            required
            value="<?= htmlspecialchars($mesaEditar['capacidad'] ?? '4') ?>"
          >
        </div>

        <div class="form__row">
          <label class="field-label" for="ubicacion">Ubicación</label>
          <input
            id="ubicacion"
            name="ubicacion"
            type="text"
            placeholder="Interior, Terraza, Barra..."
            required
            value="<?= htmlspecialchars($mesaEditar['ubicacion'] ?? 'Interior') ?>"
          >
        </div>

        <div class="form__row">
          <label class="field-label" for="estado">Estado</label>
          <?php
            $estadoActual = $mesaEditar['estado'] ?? 'LIBRE';
            $estados      = ['LIBRE','OCUPADA','CUENTA'];
          ?>
          <select id="estado" name="estado" required>
            <?php foreach ($estados as $e): ?>
              <option value="<?= $e ?>" <?= $e === $estadoActual ? 'selected' : '' ?>>
                <?= $e ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form__actions">
          <button type="submit" class="btn-primary">
            <?= $esEdicion ? "Guardar cambios" : "Crear mesa" ?>
          </button>

          <?php if ($esEdicion): ?>
            <a href="ControlMesas.php" class="btn-link">Cancelar edición</a>
          <?php endif; ?>
        </div>
      </form>
    </section>

    <!-- ================== TABLA DE MESAS ================== -->
    <section class="card">
      <h2 class="card__title">Mesas registradas</h2>

      <?php if (count($mesas) === 0): ?>
        <p>No hay mesas registradas todavía.</p>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Capacidad</th>
                <th>Ubicación</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($mesas as $m): ?>
              <tr>
                <td><?= $m['id'] ?></td>
                <td><?= htmlspecialchars($m['nombre']) ?></td>
                <td><?= $m['capacidad'] ?></td>
                <td><?= htmlspecialchars($m['ubicacion']) ?></td>
                <td><?= htmlspecialchars($m['estado']) ?></td>
                <td class="table__actions">
                  <!-- Editar: mandamos ?id= -->
                  <a
                    class="btn-small"
                    href="ControlMesas.php?id=<?= $m['id'] ?>"
                  >Editar</a>

                  <!-- Eliminar -->
                  <a
                    class="btn-small btn-danger"
                    href="../php/mesas_eliminar.php?id=<?= $m['id'] ?>"
                    onclick="return confirm('¿Eliminar la mesa &quot;<?= htmlspecialchars($m['nombre']) ?>&quot;?');"
                  >Eliminar</a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
