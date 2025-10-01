<?php
include("../../includes/db.php");

$idCompra = $_POST["idCompra"];
$nuevo_estado = $_POST["nuevo_estado"];

// Actualizar estado de la compra
$stmt = $conn->prepare("UPDATE compras SET estado = ? WHERE idCompra = ?");
$stmt->bind_param("si", $nuevo_estado, $idCompra);
$stmt->execute();

$productos_actualizados = [];

if ($nuevo_estado === "Recibida") {
  $sql = "SELECT producto_id, cantidad FROM detallecompras WHERE compra_id = ?";
  $stmt_detalle = $conn->prepare($sql);
  $stmt_detalle->bind_param("i", $idCompra);
  $stmt_detalle->execute();
  $result = $stmt_detalle->get_result();

  while ($row = $result->fetch_assoc()) {
    $producto_id = $row["producto_id"];
    $cantidad = $row["cantidad"];

    // Actualizar inventario
    $conn->query("UPDATE productos SET cantidad = cantidad + $cantidad, estado = 'Activo' WHERE id = $producto_id");

    // Guardar para mostrar botón de edición
    $productos_actualizados[] = $producto_id;
  }
}

// Guardar en sesión para mostrar botones en compras.php
session_start();
$_SESSION["productos_recibidos"] = $productos_actualizados;

header("Location: compras.php?estado_actualizado=1");
exit();
?>