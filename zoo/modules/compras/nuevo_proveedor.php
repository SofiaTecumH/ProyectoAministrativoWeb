<?php
include("../../includes/auth.php");
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"];
  $direccion = $_POST["direccion"];
  $mail = $_POST["mail"];
  $telefono = $_POST["telefono"];

  $stmt = $conn->prepare("INSERT INTO proveedores (nombre, direccion, mail, telefono) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nombre, $direccion, $mail, $telefono);
  $stmt->execute();

  header("Location: proveedores.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Proveedor</title>
  <link rel="stylesheet" href="compras.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>
  
  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Proveedores</h3>
      <ul>
        <li><a href="compras.php">Compras</a></li>
        <li><a href="nueva_compra.php">Nueva compra</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
        <li><a href="nuevo_proveedor.php" class="active">Nuevo proveedor</a></li>
      </ul>
    </aside>

    <main class="contenido">    
      <h2>Nuevo Proveedor</h2>

      <form method="POST" class="form-asistencia">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Dirección:</label>
        <input type="text" name="direccion">

        <label>Correo:</label>
        <input type="email" name="mail">

        <label>Teléfono:</label>
        <input type="text" name="telefono">

        <button type="submit">Guardar proveedor</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>