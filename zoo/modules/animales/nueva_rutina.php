<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Rutina</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Animales</h3>
      <ul>
        <li><a href="nuevo_animal.php">Registrar animal</a></li>
        <li><a href="animales.php">Ficha general</a></li>
        <li><a href="historial.php">Historial veterinario</a></li>
        <li><a href="nuevo_historial.php">Registrar nuevo historial</a></li>
        <li><a href="alimentacion.php" class="active">Alimentación y rutinas</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registrar Rutina</h2>

      <form action="guardar_rutina.php" method="POST" class="form-asistencia">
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

        <label>Tipo de dieta:</label>
        <input type="text" name="tipo_dieta" placeholder="Ej: Herbívora, Carnívora, Omnívora">

        <label>Horario de comida:</label>
        <input type="text" name="horario_comida" required>

        <label>Actividades diarias:</label>
        <textarea name="actividades" rows="3"></textarea>

        <label>Cuidador responsable:</label>
        <select name="cuidador_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $cuidadores = $conn->query("SELECT id, primerNombre, primerApellido FROM personal WHERE rol_id = (SELECT id FROM roles WHERE nombre = 'Gestión Animal')");
          while ($c = $cuidadores->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['primerNombre']} {$c['primerApellido']}</option>";
          }
          ?>
        </select>

        <label>Observaciones:</label>
        <input type="text" name="observaciones" placeholder="Ej. Cantidad, frecuencia o restriccciones">

        <button type="submit">Guardar rutina</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>