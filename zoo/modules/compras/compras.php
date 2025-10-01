<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Obtener compras con nombre de proveedor
$sql = "SELECT c.idCompra, p.nombre AS proveedor, c.fecha, c.estado, c.total
        FROM compras c
        JOIN proveedores p ON c.proveedor_id = p.idProv
        ORDER BY c.fecha DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Compras</title>
  <link rel="stylesheet" href="compras.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>
  <?php
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (isset($_GET["estado_actualizado"])) {
    echo "<div class='alerta-exito' id='alertaEstado'>
            <span class='icono'>!</span>
            <span class='texto'>Estado actualizado correctamente.</span>
        </div>";
    
    if (isset($_SESSION["productos_recibidos"])) {
        echo "<h3>Completa los datos de los productos recibidos:</h3>";
        foreach ($_SESSION["productos_recibidos"] as $pid) {
            echo "<a href='../inventario/editar_producto.php?id=$pid' class='boton-editar'>Editar producto #$pid</a><br>";
        }
        unset($_SESSION["productos_recibidos"]);
    }
  }
  ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Compras</h3>
      <ul>
        <li><a href="compras.php" class="active">Compras</a></li>
        <li><a href="nueva_compra.php">Nueva compra</a></li>
        <li><a href="proveedores.php">Proveedores</a></li>
        <li><a href="nuevo_proveedor.php">Nuevo proveedor</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Historial de Compras</h2>

      <?php if (isset($_GET["registrada"])): ?>
        <p class="mensaje-exito">Compra registrada correctamente.</p>
      <?php endif; ?>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>ID</th>
            <th>Proveedor</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Total</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['idCompra']}</td>
                      <td>{$row['proveedor']}</td>
                      <td>{$row['fecha']}</td>
                      <td>{$row['estado']}</td>
                      <td>Q " . number_format($row['total'], 2) . "</td>
                      <td>
                        <a href='detalle_compra.php?id={$row['idCompra']}' class='boton-detalle'>Ver detalle</a>
                        <a href='actualizar_estado.php?id={$row['idCompra']}' class='boton-editar'>Cambiar estado</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6'>No hay compras registradas.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
  <script>
  setTimeout(() => {
    const alerta = document.getElementById("alertaEstado");
    if (alerta) {
        alerta.style.opacity = "0";
        setTimeout(() => alerta.remove(), 500); // Elimina el elemento tras desvanecerse
    }
  }, 4000); // 4 segundos visibles
</script>

</body>
</html>