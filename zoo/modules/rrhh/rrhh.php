<?php include("../../includes/auth.php"); ?>
<?php include("../../includes/db.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>RRHH</title>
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
      <h2>Bienvenid@ al módulo RRHH</h2>
      <p>Selecciona una opción del panel lateral para comenzar.</p>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>