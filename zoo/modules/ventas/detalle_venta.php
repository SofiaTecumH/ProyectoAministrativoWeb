<?php
include("../../includes/auth.php");
include("../../includes/db.php");

// Validar ID de venta
$idVenta = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
if ($idVenta <= 0) {
  echo "ID de venta inválido.";
  exit();
}

// Obtener datos de la venta
$stmt_venta = $conn->prepare("SELECT * FROM ventas WHERE idVenta = ?");
$stmt_venta->bind_param("i", $idVenta);
$stmt_venta->execute();
$venta = $stmt_venta->get_result()->fetch_assoc();

if (!$venta) {
  echo "Venta no encontrada.";
  exit();
}

// Obtener detalle de productos vendidos
$stmt_detalle = $conn->prepare("
  SELECT dv.*, p.nombre 
  FROM detalleventas dv
  JOIN productos p ON dv.producto_id = p.id
  WHERE dv.venta_id = ?
");
$stmt_detalle->bind_param("i", $idVenta);
$stmt_detalle->execute();
$detalles = $stmt_detalle->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalle de Venta #<?= $venta["idVenta"] ?></title>
  <link rel="stylesheet" href="ventas.css">
  <style>
    .detalle-container {
      max-width: 800px;
      margin: 30px auto;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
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
    .resumen {
      margin-top: 20px;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="detalle-container">
    <h2>Detalle de Venta #<?= $venta["idVenta"] ?></h2>

    <div class="resumen">
      <p><strong>Cliente:</strong> <?= $venta["cliente"] ?: "Sin nombre" ?></p>
      <p><strong>NIT:</strong> <?= $venta["NIT"] ?: "—" ?></p>
      <p><strong>Fecha:</strong> <?= $venta["fecha"] ?></p>
      <p><strong>Método de pago:</strong> <?= $venta["metodo_pago"] ?></p>
      <p><strong>Estado:</strong> <?= $venta["estado"] ?></p>
      <p><strong>Total:</strong> Q<?= number_format($venta["total"], 2) ?></p>
    </div>

    <table>
      <thead>
        <tr>
          <th>Producto</th>
          <th>Descripción</th>
          <th>Cantidad</th>
          <th>Precio Unitario</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($d = $detalles->fetch_assoc()): ?>
          <tr>
            <td><?= $d["nombre"] ?></td>
            <td><?= $d["descripcion"] ?: "—" ?></td>
            <td><?= $d["cantidad"] ?></td>
            <td>Q<?= number_format($d["precio_unitario"], 2) ?></td>
            <td>Q<?= number_format($d["subtotal"], 2) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>