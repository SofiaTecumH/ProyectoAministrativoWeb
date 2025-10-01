<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Rutinas de Alimentación</title>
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
        <li><a href="alimentacion.php" class="active">Alimentación y rutinas</a></li>
      </ul>
    </aside>

    <main class="contenido">
        <a href="nueva_rutina.php" class="boton-nuevo">+ Registrar nueva rutina</a>
      <h2>Rutinas de Alimentación y Actividades</h2>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Animal</th>
            <th>Dieta</th>
            <th>Horario</th>
            <th>Actividades</th>
            <th>Cuidador</th>
            <th>Observaciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT r.tipo_dieta, r.horario_comida, r.actividades, r.observaciones,
                         a.nombre AS animal,
                         p.primerNombre, p.primerApellido
                  FROM rutinas r
                  JOIN animales a ON r.animal_id = a.id
                  JOIN personal p ON r.cuidador_id = p.id
                  ORDER BY a.nombre ASC";

          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['animal']}</td>
                      <td>{$row['tipo_dieta']}</td>
                      <td>{$row['horario_comida']}</td>
                      <td>{$row['actividades']}</td>
                      <td>{$row['primerNombre']} {$row['primerApellido']}</td>
                      <td>{$row['observaciones']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='5'>No hay rutinas registradas.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>