<?php
include("../../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $primerNombre = $_POST["primerNombre"];
  $segundoNombre = $_POST["segundoNombre"];
  $otrosNombres = $_POST["otrosNombres"];
  $primerApellido = $_POST["primerApellido"];
  $segundoApellido = $_POST["segundoApellido"];
  $otrosApellidos = $_POST["otrosApellidos"];
  $dpi = $_POST["dpi"];
  $puesto = $_POST["puesto"];
  $salario = $_POST["salario"];
  $areaInstalaciones = $_POST["areaInstalaciones"];
  $correo = $_POST["correo"];
  $telefono = $_POST["telefono"];
  $rol_id = $_POST["rol_id"];
  $horario_id = $_POST["horario_id"];
  $fecha_ingreso = $_POST["fecha_ingreso"];

  $sql = "INSERT INTO personal (
    primerNombre, segundoNombre, otrosNombres,
    primerApellido, segundoApellido, otrosApellidos,
    dpi, puesto, salario, areaInstalaciones,
    correo, telefono, rol_id, horario_id, fecha_ingreso
  ) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
  )";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssssssdsdssiis", 
    $primerNombre, $segundoNombre, $otrosNombres,
    $primerApellido, $segundoApellido, $otrosApellidos,
    $dpi, $puesto, $salario, $areaInstalaciones,
    $correo, $telefono, $rol_id, $horario_id, $fecha_ingreso
  );

  if ($stmt->execute()) {
    header("Location: empleados.php?success=1");
  } else {
    echo "Error al guardar: " . $conn->error;
  }

  $stmt->close();
  $conn->close();
}
?>