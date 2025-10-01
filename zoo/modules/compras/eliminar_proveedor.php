<?php
include("../../includes/db.php");

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM proveedores WHERE idProv = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: proveedores.php");
exit();
?>