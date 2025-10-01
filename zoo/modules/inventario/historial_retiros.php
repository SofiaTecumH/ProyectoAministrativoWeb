<?php
include("../../includes/auth.php");
include("../../includes/db.php");

$id = $_GET["id"]; // ID del producto

// Obtener nombre del producto
$producto = $conn->query("SELECT nombre FROM productos WHERE id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Retiros</title>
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
      <h2>Historial de Retiros</h2>
      <p><strong>Producto:</strong> <?= $producto['nombre'] ?></p>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Cantidad retirada</th>
            <th>Motivo</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT fecha, cantidad, motivo FROM retiros WHERE producto_id = $id ORDER BY fecha DESC";
          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['fecha']}</td>
                      <td>{$row['cantidad']}</td>
                      <td>{$row['motivo']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='3'>No hay retiros registrados para este producto.</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <a href="inventario.php" class="boton-nuevo">← Volver al inventario</a>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>