<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $empleado_id = $_POST["empleado_id"];
  $fecha = $_POST["fecha"];
  $estado = $_POST["estado"];

  // Verificar si ya existe asistencia para ese día
  $check = $conn->prepare("SELECT id FROM asistencias WHERE empleado_id = ? AND fecha = ?");
  $check->bind_param("is", $empleado_id, $fecha);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "Ya existe un registro de asistencia para este empleado en esa fecha.";
  } else {
    $stmt = $conn->prepare("INSERT INTO asistencias (empleado_id, fecha, observaciones) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $empleado_id, $fecha, $estado);
    if ($stmt->execute()) {
      header("Location: asistencias.php?success=1");
    } else {
      echo "Error al registrar asistencia: " . $conn->error;
    }
    $stmt->close();
  }

  $check->close();
  $conn->close();
}
?>