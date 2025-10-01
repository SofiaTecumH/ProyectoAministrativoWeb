<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Citas Veterinarias</title>
  <link rel="stylesheet" href="animales.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Veterinaria</h3>
      <ul>
        <li><a href="citas.php" class="active">Citas</a></li>
        <li><a href="nueva_cita.php">Nueva cita</a></li>
        <li><a href="historial.php">Historial médico</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Citas Veterinarias</h2>

      <a href="nueva_cita.php" class="boton-nuevo">Registrar nueva cita</a>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Animal</th>
            <th>Fecha</th>
            <th>Motivo</th>
            <th>Veterinario</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT c.fecha, c.motivo, c.estado,
                         a.nombre AS animal,
                         p.primerNombre, p.primerApellido
                  FROM citas_veterinarias c
                  JOIN animales a ON c.animal_id = a.id
                  JOIN personal p ON c.veterinario_id = p.id
                  ORDER BY c.fecha ASC";

          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['animal']}</td>
                      <td>{$row['fecha']}</td>
                      <td>{$row['motivo']}</td>
                      <td>{$row['primerNombre']} {$row['primerApellido']}</td>
                      <td>{$row['estado']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='5'>No hay citas registradas.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>