<?php
include("../../includes/db.php");

// Capturar datos generales
$proveedor_id = $_POST["proveedor_id"];
$fecha = $_POST["fecha"];
$estado = "Pendiente";

// Capturar arrays de productos
$nombres = $_POST["nombre_producto"];
$cantidades = $_POST["cantidad"];
$unidades = $_POST["unidad"];
$precios = $_POST["precio"];
$descripciones = $_POST["descripcion"];
$vencimientos = $_POST["fecha_vencimiento"];

$total = 0;
$producto_ids = [];

// Verificar e insertar productos si no existen
foreach ($nombres as $i => $nombre) {
  $nombre = trim($nombre);
  $unidad = trim($unidades[$i]);
  $precio = floatval($precios[$i]);
  $descripcion = trim($descripciones[$i] ?? "");
  $fecha_vencimiento = !empty($vencimientos[$i]) ? $vencimientos[$i] : null;
  $categoria_id = 1; // Valor por defecto, podés ajustarlo si agregás selección
  $cantidad = 0; // Se actualiza al recibir la compra

  // Buscar producto por nombre
  $stmt = $conn->prepare("SELECT id FROM productos WHERE nombre = ?");
  $stmt->bind_param("s", $nombre);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    $producto_ids[] = $producto["id"];
  } else {
    // Insertar nuevo producto como “Pendiente”
    $stmt_insert = $conn->prepare("INSERT INTO productos 
      (nombre, descripcion, precio, categoria_id, proveedor_id, cantidad, unidad, fecha_ingreso, fecha_vencimiento, estado) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Activo')");
    $stmt_insert->bind_param("ssdiiisss", 
      $nombre, $descripcion, $precio, $categoria_id, $proveedor_id, $cantidad, $unidad, $fecha, $fecha_vencimiento);
    $stmt_insert->execute();
    $producto_ids[] = $stmt_insert->insert_id;
  }
}

// Insertar cabecera de compra
$stmt_compra = $conn->prepare("INSERT INTO compras (proveedor_id, fecha, estado, total) VALUES (?, ?, ?, 0)");
$stmt_compra->bind_param("iss", $proveedor_id, $fecha, $estado);
$stmt_compra->execute();
$idCompra = $stmt_compra->insert_id;

// Insertar detalle de compra
foreach ($producto_ids as $i => $producto_id) {
  $cantidad = intval($cantidades[$i]);
  $unidad = trim($unidades[$i]);
  $precio = floatval($precios[$i]);
  $subtotal = $cantidad * $precio;
  $total += $subtotal;

  $stmt_detalle = $conn->prepare("INSERT INTO detallecompras 
    (compra_id, producto_id, cantidad, unidadMedida, precio_unitario, subtotal) 
    VALUES (?, ?, ?, ?, ?, ?)");
  $stmt_detalle->bind_param("iiisdd", $idCompra, $producto_id, $cantidad, $unidad, $precio, $subtotal);
  $stmt_detalle->execute();
}

// Actualizar total en compras
$stmt_update = $conn->prepare("UPDATE compras SET total = ? WHERE idCompra = ?");
$stmt_update->bind_param("di", $total, $idCompra);
$stmt_update->execute();

// Redirigir al historial
header("Location: compras.php?registrada=1");
exit();
?>