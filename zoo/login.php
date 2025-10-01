<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $clave = $_POST["clave"];

    $sql = "SELECT * FROM usuario WHERE mail='$usuario' AND contraseña='$clave'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION["usuario"] = $usuario;
        header("Location: dashboard.php");
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Zoo Admin - Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
  <div class="login-container">
  <h2>Iniciar sesión</h2> 
  <form method="POST" action="login.php">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="clave" placeholder="Contraseña" required>
    <button class="btn-ingresar" type="submit">Ingresar</button>
  </form>
  <div class="footer">
  </div>
</div>
</body>
</html>