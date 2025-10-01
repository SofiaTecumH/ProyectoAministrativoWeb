<?php
include("../../includes/auth.php");
include("../../includes/db.php");

$result = $conn->query("SELECT * FROM proveedores ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Proveedores</title>
  <link rel="stylesheet" href="compras.css">
</head>
<body>
  <?php include("../../includes/header.php"); ?>

  <div class="modulo-container">
    <aside class="sidebar">
      <h3>Proveedores</h3>
      <ul>
        <li><a href="compras.php">Compras</a></li>
        <li><a href="nueva_compra.php">Nueva compra</a></li>
        <li><a href="proveedores.php"class="active">Proveedores</a></li>
        <li><a href="nuevo_proveedor.php">Nuevo proveedor</a></li>
      </ul>
    </aside>

    <main class="contenido">
      <h2>Lista de Proveedores</h2>

      <table class="tabla-empleados">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($prov = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $prov["idProv"] ?></td>
              <td><?= $prov["nombre"] ?></td>
              <td><?= $prov["direccion"] ?></td>
              <td><?= $prov["mail"] ?></td>
              <td><?= $prov["telefono"] ?></td>
              <td>
                <a href="editar_proveedor.php?id=<?= $prov["idProv"] ?>" class="boton-editar">Editar</a>
                <a href="eliminar_proveedor.php?id=<?= $prov["idProv"] ?>" class="boton-eliminar" onclick="return confirm('¿Eliminar proveedor?')">Eliminar</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>