<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Obtener productos disponibles
$productos = $conn->query("SELECT id, nombre, precio FROM productos WHERE estado = 'Activo'");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nueva Venta</title>
  <link rel="stylesheet" href="ventas.css">
  <style>
    .fila-producto {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }
    .fila-producto select,
    .fila-producto input {
      flex: 1;
      padding: 8px;
    }
  </style>
  <script>
    function agregarProducto() {
      const contenedor = document.getElementById("productos");
      const fila = document.createElement("div");
      fila.className = "fila-producto";
      fila.innerHTML = `
        <select name="producto_id[]" required>
          <option value="">Seleccionar producto</option>
          <?php
          $productos->data_seek(0); // Reiniciar puntero
          while ($p = $productos->fetch_assoc()) {
            echo "<option value='{$p['id']}'>{$p['nombre']} - Q{$p['precio']}</option>";
          }
          ?>
        </select>
        <input type="number" name="cantidad[]" placeholder="Cantidad" min="1" required>
        <input type="text" name="descripcion[]" placeholder="Descripción (opcional)">
      `;
      contenedor.appendChild(fila);
    }
  </script>
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
        <aside class="sidebar">
      <h3>Animales</h3>
      <ul>
        <li><a href="ventas.php" class="active">Ventas</a></li>
        <li><a href="nueva_venta.php">Registrar nueva venta</a></li>
      </ul>
    </aside>
    <main class="contenido">
      <h2>🛒 Nueva Venta</h2>

      <form action="guardar_venta.php" method="POST" class="form-asistencia">
        <label>Cliente:</label>
        <input type="text" name="cliente" placeholder="Nombre del cliente">

        <label>NIT:</label>
        <input type="text" name="NIT" placeholder="NIT del cliente">

        <label>Método de pago:</label>
        <select name="metodo_pago" required>
          <option value="">Seleccionar</option>
          <option value="Efectivo">Efectivo</option>
          <option value="Tarjeta">Tarjeta</option>
          <option value="Transferencia">Transferencia</option>
        </select>

        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>

        <h3>Productos vendidos</h3>
        <div id="productos"></div>
        <button type="button" onclick="agregarProducto()">Agregar producto</button>

        <br><br>
        <button type="submit">Registrar venta</button>
      </form>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>