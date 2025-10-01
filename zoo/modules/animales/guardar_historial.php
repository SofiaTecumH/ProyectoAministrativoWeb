<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $animal_id = $_POST["animal_id"];
  $tratamiento_nombre = trim($_POST["tratamiento_nombre"]);
  $fecha = $_POST["fecha"];
  $observaciones = $_POST["observaciones"];
  $diagnostico = $_POST["diagnostico"];
  $medicamentos = $_POST["medicamentos"];
  $veterinario_id = $_POST["veterinario_id"];

  // Verificar si el tratamiento ya existe
  $stmt_check = $conn->prepare("SELECT id FROM tratamientos WHERE nombre = ?");
  $stmt_check->bind_param("s", $tratamiento_nombre);
  $stmt_check->execute();
  $stmt_check->store_result();

  if ($stmt_check->num_rows > 0) {
    $stmt_check->bind_result($tratamiento_id);
    $stmt_check->fetch();
  } else {
    // Insertar nuevo tratamiento
    $stmt_insert = $conn->prepare("INSERT INTO tratamientos (nombre) VALUES (?)");
    $stmt_insert->bind_param("s", $tratamiento_nombre);
    $stmt_insert->execute();
    $tratamiento_id = $stmt_insert->insert_id;
    $stmt_insert->close();
  }

  $stmt_check->close();

  // Insertar historial médico
  $stmt = $conn->prepare("INSERT INTO historialmedico (animal_id, tratamiento_id, fecha, observaciones, diagnostico, medicamentos, veterinario_id)
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("iissssi", $animal_id, $tratamiento_id, $fecha, $observaciones, $diagnostico, $medicamentos, $veterinario_id);

  if ($stmt->execute()) {
    header("Location: historial.php?success=1");
  } else {
    echo "Error al guardar historial médico: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}