<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'barbero') {
    header("Location: login.html");
    exit();
}
include 'conexion.php';

$id_barbero = $_SESSION['id_usuario'];; // Asegúrate de guardar el ID al iniciar sesión
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Barbero</title>
    <link rel="stylesheet" href="css/dashboards.css">
</head>
<body>
    <h1>Bienvenido Barbero</h1>
    <h2>Mis Citas Agendadas</h2>
    <table border="1">
        <tr>
            <th>Cliente</th><th>Fecha</th><th>Hora</th><th>Servicio</th>
        </tr>
        <?php
        $res = $conn->query("SELECT u.nombre AS cliente, c.fecha, c.hora, s.nombre AS servicio
                     FROM citas c
                     JOIN usuarios u ON c.id_cliente = u.id_usuario
                     JOIN servicios s ON c.id_servicio = s.id_servicio
                     WHERE c.id_barbero = $id_barbero");
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['cliente']}</td>
                    <td>{$row['fecha']}</td>
                    <td>{$row['hora']}</td>
                    <td>{$row['servicio']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
