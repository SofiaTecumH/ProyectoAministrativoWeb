<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Capturar datos del formulario
  $animal_id = $_POST["animal_id"];
  $tipo_dieta = trim($_POST["tipo_dieta"]);
  $horario_comida = trim($_POST["horario_comida"]);
  $actividades = trim($_POST["actividades"]);
  $cuidador_id = $_POST["cuidador_id"];
  $observaciones = $_POST["observaciones"];

  // Preparar la consulta
  $stmt = $conn->prepare("INSERT INTO rutinas (animal_id, tipo_dieta, horario_comida, actividades, cuidador_id, observaciones)
                          VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("isssis", $animal_id, $tipo_dieta, $horario_comida, $actividades, $cuidador_id, $observaciones);

  // Ejecutar y redirigir
  if ($stmt->execute()) {
    header("Location: alimentacion.php?success=1");
  } else {
    echo "Error al guardar rutina: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}