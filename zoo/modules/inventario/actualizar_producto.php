<?php
include("../../includes/db.php");

$id = $_POST["id"];
$nombre = trim($_POST["nombre"]);
$descripcion = trim($_POST["descripcion"]);
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];
$unidad = trim($_POST["unidad"]);
$fecha_ingreso = $_POST["fecha_ingreso"];
$fecha_vencimiento = $_POST["fecha_vencimiento"];
$estado = $_POST["estado"];
$retiro = intval($_POST["retiro"]);
$motivo_retiro = trim($_POST["motivo_retiro"]);

// Aplicar retiro si corresponde
if ($retiro > 0 && $retiro <= $cantidad) {
  $cantidad -= $retiro;

  // (Opcional) registrar retiro en tabla aparte
  $conn->query("INSERT INTO retiros (producto_id, cantidad, motivo, fecha) 
                VALUES ($id, $retiro, '$motivo_retiro', CURDATE())");
}

// Actualizar producto
$stmt = $conn->prepare("UPDATE productos SET 
  nombre = ?, descripcion = ?, precio = ?, cantidad = ?, unidad = ?, 
  fecha_ingreso = ?, fecha_vencimiento = ?, estado = ? WHERE id = ?");
$stmt->bind_param("ssdissssi", 
  $nombre, $descripcion, $precio, $cantidad, $unidad, 
  $fecha_ingreso, $fecha_vencimiento, $estado, $id);

if ($stmt->execute()) {
  header("Location: inventario.php?edit=1");
  exit();
} else {
  echo "Error al actualizar: " . $conn->error;
}

$stmt->close();
$conn->close();