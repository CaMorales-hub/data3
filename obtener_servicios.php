<?php
// obtener_servicios.php
require_once "conexion.php";


$sql = "SELECT id_servicio, nombre, descripcion, precio FROM servicios";
$result = $conn->query($sql);

$servicios = [];
while ($row = $result->fetch_assoc()) {
    $servicios[] = $row;
}

header('Content-Type: application/json');
echo json_encode($servicios);

$conn->close();
?>
