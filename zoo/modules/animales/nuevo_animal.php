<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Animal</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Animales</h3>
      <ul>
        <li><a href="nuevo_animal.php" class="active">Registrar animal</a></li>
        <li><a href="animales.php">Ficha general</a></li>
        <li><a href="historial.php">Historial veterinario</a></li>
        <li><a href="alimentacion.php">Alimentación y rutinas</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registro de Animal</h2>

      <form action="guardar_animal.php" method="POST" class="form-asistencia">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Especie:</label>
        <select name="especie_id" required>
          <option value="">-- Selecciona --</option>
          <option value="1">Mamíferos</option>
          <option value="2">Reptiles</option>
          <option value="3">Aves</option>
          <option value="4">Peces y acuáticos</option>
          <option value="5">Anfibios e insectos</option>
          <?php
          $especies = $conn->query("SELECT id, nombre FROM especies");
          while ($e = $especies->fetch_assoc()) {
            echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
          }
          ?>
        </select>

        <label>Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required>

        <label>Sexo:</label>
        <select name="sexo" required>
          <option value="M">Macho</option>
          <option value="F">Hembra</option>
        </select>

        <label>Área:</label>
        <select name="area_id" required>
          <option value="">-- Selecciona --</option>
          <option value="1">Sabana africana</option>
          <option value="2">Selva tropical</option>
          <option value="3">Bosque templado</option>
          <option value="4">Desierto</option>
          <option value="5">Pantano</option>
          <option value="6">Acuario</option>
          <option value="7">Aviario</option>
          <option value="8">Reptilario</option>
          <option value="9">Zona nocturna</option>
          <option value="10">Área de conservación</option>
          <option value="11">Zona de cuarentena</option>
          <option value="12">Área de recuperación veterinaria</option>
          <?php
          $areas = $conn->query("SELECT id, nombre FROM areas");
          while ($a = $areas->fetch_assoc()) {
            echo "<option value='{$a['id']}'>{$a['nombre']}</option>";
          }
          ?>
        </select>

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

        <button type="submit">Registrar animal</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>