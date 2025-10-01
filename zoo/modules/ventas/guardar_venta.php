<?php
include("../../includes/db.php");

// Capturar datos del formulario
$cliente      = $_POST["cliente"];
$NIT          = $_POST["NIT"];
$metodo_pago  = $_POST["metodo_pago"];
$fecha        = $_POST["fecha"];
$producto_ids = $_POST["producto_id"];
$cantidades   = $_POST["cantidad"];
$descripciones = $_POST["descripcion"];

$total = 0;

// Insertar cabecera de venta
$stmt_venta = $conn->prepare("INSERT INTO ventas (cliente, NIT, fecha, metodo_pago, total, estado) VALUES (?, ?, ?, ?, 0, 'Pagada')");
$stmt_venta->bind_param("ssss", $cliente, $NIT, $fecha, $metodo_pago);
$stmt_venta->execute();
$idVenta = $stmt_venta->insert_id;

// Insertar detalle por cada producto
foreach ($producto_ids as $i => $producto_id) {
  $cantidad    = intval($cantidades[$i]);
  $descripcion = $descripciones[$i];

  // Obtener precio actual del producto
  $stmt_precio = $conn->prepare("SELECT precio FROM productos WHERE id = ?");
  $stmt_precio->bind_param("i", $producto_id);
  $stmt_precio->execute();
  $precio = $stmt_precio->get_result()->fetch_assoc()["precio"];

  $subtotal = $cantidad * $precio;
  $total += $subtotal;

  // Insertar detalle
  $stmt_detalle = $conn->prepare("INSERT INTO detalleventas (venta_id, producto_id, cantidad, precio_unitario, subtotal, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt_detalle->bind_param("iiidds", $idVenta, $producto_id, $cantidad, $precio, $subtotal, $descripcion);
  $stmt_detalle->execute();

  // Actualizar inventario (opcional)
  $conn->query("UPDATE productos SET cantidad = cantidad - $cantidad WHERE id = $producto_id");
}

// Actualizar total en la venta
$stmt_update = $conn->prepare("UPDATE ventas SET total = ? WHERE idVenta = ?");
$stmt_update->bind_param("di", $total, $idVenta);
$stmt_update->execute();

// Redirigir al historial
header("Location: ventas.php?registrada=1");
exit();
?>