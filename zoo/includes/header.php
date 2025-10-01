<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Zoo Admin</title>
  <style>
    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #4CAF50;
      color: #fff;
      padding: 15px 30px;
    }

    .main-header .logo h1 {
      margin: 0;
      font-size: 24px;
    }

    .logo a {
      text-decoration: none;
      color: inherit;
    }

    .logo a:hover h1 {
      text-decoration: underline;
      opacity: 0.9;
    }

    .user-info {
      font-size: 14px;
    }

    .logout-link {
      margin-left: 12px;
      color: #f1c40f;
      text-decoration: none;
    }

    .logout-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<header class="main-header">
  <div class="logo">
    <a href="/zoo/dashboard.php">
      <h1>🐾 Zoo Admin</h1>
    </a>
  </div>
  <div class="user-info">
    <span>Usuario: <?php echo $_SESSION["usuario"]; ?></span>
    <a href="/zoo/logout.php" class="logout-link">Cerrar sesión</a>
  </div>
</header>

</body>
</html>