<?php
require_once "conexion.php";
header('Content-Type: application/json');

$sql = "SELECT id_usuario, nombre, foto FROM usuarios WHERE rol = 'barbero'";
$result = $conn->query($sql);

$barberos = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Si la foto es NULL o vacía, pon cadena vacía
        $row['foto'] = (!empty($row['foto']) && strtolower($row['foto']) !== "null") ? $row['foto'] : "";
        $barberos[] = $row;
    }
}
echo json_encode($barberos);
?>
