<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre = $_POST["nombre"];
  $especie_id = $_POST["especie_id"];
  $fecha_nacimiento = $_POST["fecha_nacimiento"];
  $sexo = $_POST["sexo"];
  $area_id = $_POST["area_id"];
  $veterinario_id = $_POST["veterinario_id"];

  $stmt = $conn->prepare("INSERT INTO animales (nombre, especie_id, fecha_nacimiento, sexo, area_id, veterinario_id) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sissii", $nombre, $especie_id, $fecha_nacimiento, $sexo, $area_id, $veterinario_id);

  if ($stmt->execute()) {
    header("Location: animales.php?success=1");
  } else {
    echo "Error al registrar animal: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}