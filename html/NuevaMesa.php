<?php
// html/NuevaMesa.php
require_once "../php/config.php"; // por si luego quieres validar algo

$from = $_GET['from'] ?? 'comandero'; // para saber a dónde regresar
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar mesa - SOFTINVENT</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="../css/controlmesas.css">
</head>
<body>
  <main class="page">
    <a href="<?php echo $from === 'admin' ? 'ControlMesas.php' : 'Comandero.html'; ?>" class="link-back">
      &lt; Volver
    </a>

    <section class="card form-card">
      <h1 class="card__title">Registrar nueva mesa</h1>
      <p class="page__subtitle">
        Crea una mesa disponible para asignar pedidos en el comandero.
      </p>

      <form class="form" method="POST" action="../php/mesas_guardar.php">
        <!-- Indicamos de dónde venimos para redirigir correctamente -->
        <input type="hidden" name="origen" value="<?php echo htmlspecialchars($from); ?>">

        <div class="form__row">
          <label class="field-label" for="nombre">Nombre de mesa</label>
          <input
            id="nombre"
            name="nombre"
            type="text"
            required
            placeholder="Ej. Mesa 5, Terraza 2..."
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
            value="4"
          >
        </div>

        <div class="form__row">
          <label class="field-label" for="ubicacion">Ubicación</label>
          <input
            id="ubicacion"
            name="ubicacion"
            type="text"
            required
            placeholder="Interior, Terraza, Barra..."
            value="Interior"
          >
        </div>

        <!-- Estado siempre LIBRE para mesas nuevas -->
        <input type="hidden" name="estado" value="LIBRE">

        <div class="form__actions">
          <button type="submit" class="btn-primary">Crear mesa</button>
          <a href="<?php echo $from === 'admin' ? 'ControlMesas.php' : 'Comandero.html'; ?>" class="btn-link">
            Cancelar
          </a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
