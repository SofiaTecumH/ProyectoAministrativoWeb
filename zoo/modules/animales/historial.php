<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial Médico</title>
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
        <li><a href="historial.php" class="active">Historial veterinario</a></li>
        <li><a href="nuevo_historial.php">Registrar nuevo historial</a></li>
        <li><a href="alimentacion.php">Alimentación y rutinas</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Historial Médico</h2>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Animal</th>
            <th>Fecha</th>
            <th>Diagnóstico</th>
            <th>Tratamiento</th>
            <th>Medicamentos</th>
            <th>Veterinario</th>
            <th>Observaciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT h.fecha, h.diagnostico, h.medicamentos, h.observaciones,
                         a.nombre AS animal,
                         t.nombre AS tratamiento,
                         p.primerNombre, p.primerApellido
                  FROM historialmedico h
                  JOIN animales a ON h.animal_id = a.id
                  JOIN tratamientos t ON h.tratamiento_id = t.id
                  JOIN personal p ON h.veterinario_id = p.id
                  ORDER BY h.fecha DESC";

          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['animal']}</td>
                      <td>{$row['fecha']}</td>
                      <td>{$row['diagnostico']}</td>
                      <td>{$row['tratamiento']}</td>
                      <td>{$row['medicamentos']}</td>
                      <td>{$row['primerNombre']} {$row['primerApellido']}</td>
                      <td>{$row['observaciones']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='7'>No hay registros médicos disponibles.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>