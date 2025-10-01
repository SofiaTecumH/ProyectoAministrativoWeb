<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Producto</title>
  <link rel="stylesheet" href="inv.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Inventario</h3>
      <ul>
        <li><a href="inventario.php">Inventario</a></li>
        <li><a href="nuevo_producto.php" class="active">Nuevo producto</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Registrar Nuevo Producto</h2>

      <form action="guardar_producto.php" method="POST" class="form-asistencia">
        <label>Nombre del producto:</label>
        <input type="text" name="nombre" placeholder="Ej: Croquetas Adulto, Antibiótico X" required>

        <label>Descripción:</label>
        <textarea name="descripcion" placeholder="Presentación, uso, instrucciones..." rows="3"></textarea>

        <label>Precio (Q):</label>
        <input type="number" step="0.01" name="precio" placeholder="Ej: 125.50" required>

        <label>Categoría:</label>
        <select name="categoria_id" required>
          <option value="">-- Selecciona --</option>
          <option value="1">Alimento seco</option>
          <option value="2">Alimento húmedo</option>
          <option value="3">Suplemento nutricional</option>
          <option value="4">Medicamento oral</option>
          <option value="5">Medicamento tópico</option>
          <option value="6">Material veterinario</option>
          <option value="7">Limpieza e higiene</option>
          <option value="8">Emergencia médica</option>
          <option value="9">Reproducción y cría</option>
          <option value="10">Otros</option>
          <?php
          $categorias = $conn->query("SELECT id, nombre FROM categorias");
          while ($cat = $categorias->fetch_assoc()) {
            echo "<option value='{$cat['id']}'>{$cat['nombre']}</option>";
          }
          ?>
        </select>

        <label>Proveedor:</label>
        <select name="proveedor_id" required>
          <option value="">-- Selecciona --</option>
          <?php
          $proveedores = $conn->query("SELECT idProv, nombre FROM proveedores");
          while ($prov = $proveedores->fetch_assoc()) {
            echo "<option value='{$prov['idProv']}'>{$prov['nombre']}</option>";
          }
          ?>
        </select>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" placeholder="Ej: 50" required>

        <label>Unidad:</label>
        <input type="text" name="unidad" placeholder="Ej: kg, ml, tabletas" required>

        <label>Fecha de ingreso:</label>
        <input type="date" name="fecha_ingreso" required>

        <label>Fecha de vencimiento:</label>
        <input type="date" name="fecha_vencimiento">

        <label>Estado:</label>
        <select name="estado">
          <option value="Activo">Activo</option>
          <option value="Agotado">Agotado</option>
          <option value="Vencido">Vencido</option>
        </select>

        <button type="submit">Guardar producto</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>