<?php
include("../../includes/auth.php");
include("../../includes/db.php");

$id = $_GET["id"];
$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <link rel="stylesheet" href="inv.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Inventario</h3>
      <ul>
        <li><a href="inventario.php">Inventario</a></li>
        <li><a href="nuevo_producto.php">Nuevo producto</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Editar Producto</h2>

      <form action="actualizar_producto.php" method="POST" class="form-asistencia">
        <input type="hidden" name="id" value="<?= $producto['id'] ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion"><?= $producto['descripcion'] ?></textarea>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>

        <label>Cantidad actual:</label>
        <input type="number" name="cantidad" value="<?= $producto['cantidad'] ?>" required>

        <label>Unidad:</label>
        <input type="text" name="unidad" value="<?= $producto['unidad'] ?>" required>

        <label>Fecha de ingreso:</label>
        <input type="date" name="fecha_ingreso" value="<?= $producto['fecha_ingreso'] ?>" required>

        <label>Fecha de vencimiento:</label>
        <input type="date" name="fecha_vencimiento" value="<?= $producto['fecha_vencimiento'] ?>">

        <label>Estado:</label>
        <select name="estado">
          <option value="Activo" <?= $producto['estado'] == 'Activo' ? 'selected' : '' ?>>Activo</option>
          <option value="Agotado" <?= $producto['estado'] == 'Agotado' ? 'selected' : '' ?>>Agotado</option>
          <option value="Vencido" <?= $producto['estado'] == 'Vencido' ? 'selected' : '' ?>>Vencido</option>
        </select>

        <hr>

        <h3>Retiro de mercadería</h3>

        <label>Unidades a retirar:</label>
        <input type="number" name="retiro" min="0" placeholder="Ej: 5">

        <label>Motivo del retiro:</label>
        <textarea name="motivo_retiro" placeholder="Ej: vencido, uso interno, donación..."></textarea>

        <button type="submit">Actualizar producto</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>