<?php
include("../../includes/auth.php");
include("../../includes/db.php");

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = $_POST["nombre"];
  $direccion = $_POST["direccion"];
  $mail = $_POST["mail"];
  $telefono = $_POST["telefono"];

  $stmt = $conn->prepare("UPDATE proveedores SET nombre = ?, direccion = ?, mail = ?, telefono = ? WHERE idProv = ?");
  $stmt->bind_param("ssssi", $nombre, $direccion, $mail, $telefono, $id);
  $stmt->execute();

  header("Location: proveedores.php");
  exit();
}

$stmt = $conn->prepare("SELECT * FROM proveedores WHERE idProv = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$prov = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Proveedor</title>
  <link rel="stylesheet" href="compras.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <main class="contenido">
      <h2>Editar Proveedor</h2>

      <form method="POST" class="form-asistencia">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $prov["nombre"] ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?= $prov["direccion"] ?>">

        <label>Correo:</label>
        <input type="email" name="mail" value="<?= $prov["mail"] ?>">

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?= $prov["telefono"] ?>">

        <button type="submit">Actualizar proveedor</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>