<?php
$servername = "localhost";
$username = "root";
$password = "vaker2003";
$dbname = "sys";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
