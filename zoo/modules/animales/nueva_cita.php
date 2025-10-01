<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Cita Veterinaria</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Veterinaria</h3>
      <ul>
        <li><a href="citas.php">Citas</a></li>
        <li><a href="nueva_cita.php" class="active">Nueva cita</a></li>
        <li><a href="historial.php">Historial médico</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registrar Nueva Cita Veterinaria</h2>

      <form action="guardar_cita.php" method="POST" class="form-asistencia">
        <label>Animal:</label>
        <select name="animal_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $animales = $conn->query("SELECT id, nombre FROM animales");
          while ($a = $animales->fetch_assoc()) {
            echo "<option value='{$a['id']}'>{$a['nombre']}</option>";
          }
          ?>
        </select>

        <label>Fecha de la cita:</label>
        <input type="date" name="fecha" required>

        <label>Motivo:</label>
        <textarea name="motivo" placeholder="Ej: Vacunación, chequeo general, cirugía" rows="2"></textarea>

        <label>Veterinario asignado:</label>
        <select name="veterinario_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $vets = $conn->query("SELECT id, primerNombre, primerApellido FROM personal WHERE rol_id = (SELECT id FROM roles WHERE nombre = 'Gestión Animal')");
          while ($v = $vets->fetch_assoc()) {
            echo "<option value='{$v['id']}'>{$v['primerNombre']} {$v['primerApellido']}</option>";
          }
          ?>
        </select>

        <button type="submit">Registrar cita</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>