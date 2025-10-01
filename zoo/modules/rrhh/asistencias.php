<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asistencias</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>RRHH</h3>
      <ul>
        <li><a href="nuevo_empleado.php">Registrar empleado</a></li>
        <li><a href="empleados.php">Empleados</a></li>
        <li><a href="asistencias.php">Asistencias</a></li>
        <li><a href="horarios.php">Horarios</a></li>
        <li><a href="roles.php">Roles y permisos</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registro de Asistencias</h2>

      <form action="guardar_asistencias.php" method="POST" class="form-asistencia">
        <label>Empleado:</label>
        <select name="empleado_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $empleados = $conn->query("SELECT id, primerNombre, primerApellido FROM personal");
          while ($e = $empleados->fetch_assoc()) {
            echo "<option value='{$e['id']}'>{$e['primerNombre']} {$e['primerApellido']}</option>";
          }
          ?>
        </select>

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <label>Estado:</label>
        <select name="estado" required>
          <option value="Presente">Presente</option>
          <option value="Ausente">Ausente</option>
          <option value="Tarde">Tarde</option>
          <option value="Permiso">Permiso</option>
        </select>

        <button type="submit">Registrar asistencia</button>
      </form>

      <h3>Asistencias recientes</h3>
      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Empleado</th>
            <th>Fecha</th>
            <th>Estado</th>
          </tr>
        </thead>    
        <tbody>
          <?php
          $sql = "SELECT a.fecha, a.observaciones, p.primerNombre, p.primerApellido
                  FROM asistencias a
                  JOIN personal p ON a.empleado_id = p.id
                  ORDER BY a.fecha DESC
                  LIMIT 20";
          $result = $conn->query($sql);
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['primerNombre']} {$row['primerApellido']}</td>
                    <td>{$row['fecha']}</td>
                    <td>{$row['observaciones']}</td>
                  </tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

</body>
</html>