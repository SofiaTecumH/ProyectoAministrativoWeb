<?php
$host = "localhost";
$user = "admin1";
$pass = "root";
$dbname = "zoo";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>