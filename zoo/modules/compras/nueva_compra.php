<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Obtener proveedores
$proveedores = $conn->query("SELECT idProv, nombre FROM proveedores");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Compra</title>
  <link rel="stylesheet" href="compras.css">
  <script>
    function agregarProducto() {
      const contenedor = document.getElementById("productos");
      const fila = document.createElement("div");
      fila.className = "fila-producto";
      fila.innerHTML = `
        <input type="text" name="nombre_producto[]" placeholder="Nombre del producto" required>
        <input type="number" name="cantidad[]" placeholder="Cantidad" required>
        <input type="text" name="unidad[]" placeholder="Unidad" required>
        <input type="number" step="0.01" name="precio[]" placeholder="Precio unitario" required>
        <input type="text" name="descripcion[]" placeholder="Descripción (opcional)">
        <input type="date" name="fecha_vencimiento[]" placeholder="Fecha de vencimiento (opcional)">
      `;
      contenedor.appendChild(fila);
    }
  </script>
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Compras</h3>
      <ul>
        <li><a href="compras.php">Compras</a></li>
        <li><a href="compras.php" class="active">Historial de compras</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Nueva Compra</h2>

      <form action="guardar_compra.php" method="POST" class="form-asistencia">
        <label>Proveedor:</label>
        <select name="proveedor_id" required>
          <option value="">Seleccionar proveedor</option>
          <?php while ($prov = $proveedores->fetch_assoc()) {
            echo "<option value='{$prov['idProv']}'>{$prov['nombre']}</option>";
          } ?>
        </select>

        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>

        <h3>Productos</h3>
        <div id="productos"></div>
        <button type="button" onclick="agregarProducto()">Agregar producto</button>

        <button type="submit">Registrar compra</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>