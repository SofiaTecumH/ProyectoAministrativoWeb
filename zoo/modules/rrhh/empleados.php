<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Empleados</title>
  <link rel="stylesheet" href="style.css"> <!-- Ruta ajustada -->
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="rrhh-container">
    <h2>👥 Gestión de Empleados</h2>
    <a href="nuevo_empleado.php" class="btn-agregar">Nuevo empleado</a>

    <table class="tabla-empleados">
      <thead>
      <tr>
        <th>ID</th>
        <th>Primer Nombre</th>
        <th>Segundo Nombre</th>
        <th>Otros nombres</th>
        <th>Primer apellido</th>
        <th>Segundo apellido</th>
        <th>Otros apellidos</th>
        <th>DPI</th>
        <th>Puesto</th>
        <th>Salario</th>
        <th>Area</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Rol</th>
        <th>Horario</th>
        <th>Fecha de ingreso</th>
      </tr>
    </thead>
      <tbody>
        <?php
      $sql = "SELECT * FROM personal";
      $result = $conn->query($sql);

      while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['primerNombre']}</td>";
        echo "<td>{$row['segundoNombre']}</td>";
        echo "<td>{$row['otrosNombres']}</td>";
        echo "<td>{$row['primerApellido']}</td>";
        echo "<td>{$row['segundoApellido']}</td>";
        echo "<td>{$row['otrosApellidos']}</td>";
        echo "<td>{$row['dpi']}</td>";
        echo "<td>{$row['puesto']}</td>";
        echo "<td>{$row['salario']}</td>";
        echo "<td>{$row['areaInstalaciones']}</td>";
        echo "<td>{$row['correo']}</td>";
        echo "<td>{$row['telefono']}</td>";
        echo "<td>{$row['rol_id']}</td>";
        echo "<td>{$row['horario_id']}</td>";
        echo "<td>{$row['fecha_ingreso']}</td>";
        echo "<td>
                <a href='editar_empleado.php?id={$row['id']}'>✏️</a>
                <a href='eliminar_empleado.php?id={$row['id']}' onclick='return confirm(\"¿Eliminar este empleado?\")'>🗑️</a>
              </td>";
        echo "</tr>";
      }
      ?>
      </tbody>
    </table>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>