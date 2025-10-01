<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $animal_id = $_POST["animal_id"];
  $fecha = $_POST["fecha"];
  $motivo = trim($_POST["motivo"]);
  $veterinario_id = $_POST["veterinario_id"];
  $estado = "Pendiente";

  $stmt = $conn->prepare("INSERT INTO citas_veterinarias (animal_id, fecha, motivo, veterinario_id, estado)
                          VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issis", $animal_id, $fecha, $motivo, $veterinario_id, $estado);

  if ($stmt->execute()) {
    header("Location: citas.php?success=1");
  } else {
    echo "Error al guardar la cita: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}