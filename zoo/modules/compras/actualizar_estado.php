<?php
include("../../includes/auth.php");
include("../../includes/db.php");

$idCompra = $_GET["id"];

// Obtener estado actual
$sql = "SELECT estado FROM compras WHERE idCompra = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idCompra);
$stmt->execute();
$result = $stmt->get_result();
$compra = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cambiar Estado</title>
  <link rel="stylesheet" href="compras.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Compras</h3>
      <ul>
        <li><a href="compras.php">Historial de compras</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Cambiar Estado de Compra</h2>

      <form action="procesar_estado.php" method="POST" class="form-asistencia">
        <input type="hidden" name="idCompra" value="<?= $idCompra ?>">

        <label>Estado actual:</label>
        <input type="text" value="<?= $compra['estado'] ?>" disabled>

        <label>Nuevo estado:</label>
        <select name="nuevo_estado" required>
          <option value="">Seleccionar estado</option>
          <option value="Pendiente">Pendiente</option>
          <option value="Recibida">Recibida</option>
          <option value="Cancelada">Cancelada</option>
        </select>

        <button type="submit">Actualizar estado</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>