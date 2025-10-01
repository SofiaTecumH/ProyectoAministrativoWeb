<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Administración - Zoo</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("includes/auth.php"); ?>
  <?php include("includes/header.php"); ?>

  <div class="dashboard-container">
    <h2>Bienvenido</h2>
    <div class="module-grid">
      <a href="modules/rrhh/rrhh.php" class="module-card">Recursos Humanos</a>
      <a href="modules/animales/animales.php" class="module-card">Animales</a>
      <a href="modules/animales/citas.php" class="module-card">Veterinaria</a>
      <a href="modules/inventario/inventario.php" class="module-card">Inventario</a>
      <a href="modules/compras/compras.php" class="module-card">Compras</a>
      <a href="modules/ventas/ventas.php" class="module-card">Ventas</a>
      <a href="logout.php" class="module-card logout">🔓 Salir</a>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</body>
</html>