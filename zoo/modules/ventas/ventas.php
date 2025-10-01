<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Obtener todas las ventas
$ventas = $conn->query("SELECT * FROM ventas ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Ventas</title>
  <link rel="stylesheet" href="ventas.css">
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 10px;
      border-bottom: 1px solid #ccc;
      text-align: left;
    }
    th {
      background-color: #f4f4f4;
    }
    .estado {
      font-weight: bold;
      color: #2c3e50;
    }
  </style>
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
      <h2>Historial de Ventas</h2>

      <?php if (isset($_GET["registrada"])): ?>
        <p style="color: green;">Venta registrada exitosamente.</p>
      <?php endif; ?>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>NIT</th>
            <th>Fecha</th>
            <th>Método de pago</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($v = $ventas->fetch_assoc()): ?>
            <tr>
              <td><?= $v["idVenta"] ?></td>
              <td><?= $v["cliente"] ?: "Sin nombre" ?></td>
              <td><?= $v["NIT"] ?: "—" ?></td>
              <td><?= $v["fecha"] ?></td>
              <td><?= $v["metodo_pago"] ?></td>
              <td>Q<?= number_format($v["total"], 2) ?></td>
              <td class="estado"><?= $v["estado"] ?></td>
              <td><a href="detalle_venta.php?id=<?= $v["idVenta"] ?>">Ver</a></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </main>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>