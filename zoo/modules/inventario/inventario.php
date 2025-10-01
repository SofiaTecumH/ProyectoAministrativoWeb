<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Función para verificar si el producto está por vencer
function estaPorVencer($fecha_vencimiento) {
  if (!$fecha_vencimiento) return false;
  $hoy = date("Y-m-d");
  $limite = date("Y-m-d", strtotime("+30 days"));
  return ($fecha_vencimiento >= $hoy && $fecha_vencimiento <= $limite);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario</title>
  <link rel="stylesheet" href="inv.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Inventario</h3>
      <ul>
        <li><a href="inventario.php" class="active">Inventario</a></li>
        <li><a href="nuevo_producto.php">Nuevo producto</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Inventario General</h2>

      <a href="nuevo_producto.php" class="boton-nuevo">Registrar nuevo producto</a>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio (Q)</th>
            <th>Categoría</th>
            <th>Proveedor</th>
            <th>Cantidad</th>
            <th>Unidad</th>
            <th>Ingreso</th>
            <th>Vencimiento</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT p.*, 
                         c.nombre AS categoria, 
                         pr.nombre AS proveedor 
                  FROM productos p
                  LEFT JOIN categorias c ON p.categoria_id = c.id
                  LEFT JOIN proveedores pr ON p.proveedor_id = pr.idProv
                  ORDER BY p.fecha_ingreso DESC";

          $result = $conn->query($sql);

          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              $clase = "";
              if ($row['cantidad'] <= 5) $clase = "stock-bajo";
              elseif (estaPorVencer($row['fecha_vencimiento'])) $clase = "por-vencer";

              echo "<tr class='$clase'>
                      <td>{$row['nombre']}</td>
                      <td>{$row['descripcion']}</td>
                      <td>Q {$row['precio']}</td>
                      <td>{$row['categoria']}</td>
                      <td>{$row['proveedor']}</td>
                      <td>{$row['cantidad']}</td>
                      <td>{$row['unidad']}</td>
                      <td>{$row['fecha_ingreso']}</td>
                      <td>{$row['fecha_vencimiento']}</td>
                      <td>
                        {$row['estado']}<br>
                        <a href='editar_producto.php?id={$row['id']}' class='boton-inv'>Editar</a>
                        <a href='historial_retiros.php?id={$row['id']}' class='boton-inv'>Ver retiros</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='10'>No hay productos registrados.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>