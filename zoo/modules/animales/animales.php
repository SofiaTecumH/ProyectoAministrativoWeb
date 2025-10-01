<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficha de Animales</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Animales</h3>
      <ul>
        <li><a href="nuevo_animal.php">Registrar animal</a></li>
        <li><a href="animales.php" class="active">Ficha general</a></li>
        <li><a href="historial.php">Historial veterinario</a></li>
        <li><a href="nuevo_historial.php">Registrar nuevo historial</a></li>
        <li><a href="alimentacion.php">Alimentación y rutinas</a></li>
        
      </ul>
    </aside>

    <main class="contenido">
      <h2>🐾 Ficha de Animales</h2>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Especie</th>
            <th>Fecha Nac.</th>
            <th>Sexo</th>
            <th>Área</th>
            <th>Veterinario</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT a.nombre, a.fecha_nacimiento, a.sexo,
                         e.nombre AS especie,
                         ar.nombre AS area,
                         p.primerNombre, p.primerApellido
                  FROM animales a
                  JOIN especies e ON a.especie_id = e.id
                  JOIN areas ar ON a.area_id = ar.id
                  JOIN personal p ON a.veterinario_id = p.id
                  ORDER BY a.nombre ASC";

          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['nombre']}</td>
                      <td>{$row['especie']}</td>
                      <td>{$row['fecha_nacimiento']}</td>
                      <td>" . ($row['sexo'] == 'M' ? 'Macho' : 'Hembra') . "</td>
                      <td>{$row['area']}</td>
                      <td>{$row['primerNombre']} {$row['primerApellido']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6'>No hay animales registrados.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>