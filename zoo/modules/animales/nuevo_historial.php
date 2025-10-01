<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Historial Médico</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <li><a href="animales.php"><h3>Animales</h3></a></li>
      <ul>
        <li><a href="nuevo_animal.php">Registrar animal</a></li>
        <li><a href="animales.php">Ficha general</a></li>
        <li><a href="historial.php">Historial veterinario</a></li>
        <li><a href="nuevo_historial.php" class="active">Registrar nuevo historial</a></li>
        <li><a href="alimentacion.php">Alimentación y rutinas</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registrar Historial Médico</h2>

      <form action="guardar_historial.php" method="POST" class="form-asistencia">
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


        <label>Tratamiento aplicado:</label>
        <input type="text" name="tratamiento_nombre" required>


        <label>Fecha de atención:</label>
        <input type="date" name="fecha" required>


        <label>Diagnóstico:</label>
        <textarea name="diagnostico" rows="2" required></textarea>

        <!-- Medicamentos -->
        <label>Medicamentos:</label>
        <textarea name="medicamentos" rows="2"></textarea>


        <label>Observaciones:</label>
        <textarea name="observaciones" rows="2"></textarea>


        <label>Veterinario responsable:</label>
        <select name="veterinario_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $vets = $conn->query("SELECT id, primerNombre, primerApellido FROM personal WHERE rol_id = (SELECT id FROM roles WHERE nombre = 'Gestión Animal')");
          while ($v = $vets->fetch_assoc()) {
            echo "<option value='{$v['id']}'>{$v['primerNombre']} {$v['primerApellido']}</option>";
          }
          ?>
        </select>

        <button type="submit">Registrar atención</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>