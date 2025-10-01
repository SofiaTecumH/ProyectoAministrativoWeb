<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Capturar datos del formulario
  $nombre = trim($_POST["nombre"]);
  $descripcion = trim($_POST["descripcion"]);
  $precio = $_POST["precio"];
  $categoria_id = $_POST["categoria_id"];
  $proveedor_id = $_POST["proveedor_id"];
  $cantidad = $_POST["cantidad"];
  $unidad = trim($_POST["unidad"]);
  $fecha_ingreso = $_POST["fecha_ingreso"];
  $fecha_vencimiento = $_POST["fecha_vencimiento"];
  $estado = $_POST["estado"];

  $stmt = $conn->prepare("INSERT INTO productos 
    (nombre, descripcion, precio, categoria_id, proveedor_id, cantidad, unidad, fecha_ingreso, fecha_vencimiento, estado)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  
  $stmt->bind_param("ssdiiissss", 
    $nombre, 
    $descripcion, 
    $precio, 
    $categoria_id, 
    $proveedor_id, 
    $cantidad, 
    $unidad, 
    $fecha_ingreso, 
    $fecha_vencimiento, 
    $estado
  );

  // Ejecutar y redirigir
  if ($stmt->execute()) {
    header("Location: inventario.php?success=1");
    exit();
  } else {
    echo "Error al guardar el producto: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}