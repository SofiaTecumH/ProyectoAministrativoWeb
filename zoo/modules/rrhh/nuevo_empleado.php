<?php
include("../../includes/auth.php");
include("../../includes/db.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Empleado</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="form-container">
    <h2>Registrar Nuevo Empleado</h2>
    <form action="guardar_empleado.php" method="POST">
      <label>Primer nombre:</label>
      <input type="text" name="primerNombre" required>

      <label>Segundo nombre:</label>
      <input type="text" name="segundoNombre">

      <label>Otros nombres:</label>
      <input type="text" name="otrosNombres">

      <label>Primer apellido:</label>
      <input type="text" name="primerApellido" required>

      <label>Segundo apellido:</label>
      <input type="text" name="segundoApellido">

      <label>Otros apellidos:</label>
      <input type="text" name="otrosApellidos">

      <label>DPI:</label>
      <input type="number" name="dpi" required>

      <label>Puesto:</label>
      <input type="text" name="puesto" required>

      <label>Salario:</label>
      <input type="number" step="0.01" name="salario" required>

      <label>Área de instalaciones:</label>
      <input type="text" name="areaInstalaciones">

      <label>Correo:</label>
      <input type="email" name="correo" required>

      <label>Teléfono:</label>
      <input type="text" name="telefono">

      <label>Rol:</label>
      <select name="rol_id" required>
        <option value="">-- Selecciona un rol --</option>
        <option value="1">Administración</option>
        <option value="2">Gestión Animal</option>
        <option value="3">Logística y Finanzas</option>
        <option value="4">Gestión de Visitantes</option>
        <option value="5">Gerencia</option>
        <option value="6">RRHH</option>
        <option value="7">IT</option>
        <?php
        $roles = $conn->query("SELECT id, nombre FROM roles");
        while ($r = $roles->fetch_assoc()) {
          echo "<option value='{$r['id']}'>{$r['nombre']}</option>";
        }
        ?>
      </select>

      <label>Horario:</label>
      <select name="horario_id" required>
        <option value="">-- Selecciona un horario --</option>
        <option value="1">Turno matutino | 8:00 - 16:00</option>
        <option value="2">Turno vespertino | 14:00 - 22:00 </option>
        <option value="3">Turno nocturno | 22:00 - 6:00 </option>
        <option value="4">Horario Oficinas | 9:00 - 17:00 </option>
        
        <?php
        $horarios = $conn->query("SELECT id, nombre FROM horarios");
        while ($h = $horarios->fetch_assoc()) {
          echo "<option value='{$h['id']}'>{$h['nombre']}</option>";
        }
        ?>
      </select>

      <label>Fecha de ingreso:</label>
      <input type="date" name="fecha_ingreso" required>

      <button type="submit">Guardar</button>
    </form>
    <a href="empleados.php" class="btn-volver">← Volver al listado</a>
  </div>

  <?php include("../../includes/footer.php"); ?>
</body>
</html>