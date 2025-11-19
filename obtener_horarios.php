<?php
require 'conexion.php';
$id_barbero = intval($_GET['id_barbero']);
$id_servicio = intval($_GET['id_servicio']);
// Simulación: hoy y mañana de 9 a 16 cada hora
$horas = ['09:00:00','10:00:00','11:00:00','12:00:00','13:00:00','14:00:00','15:00:00','16:00:00'];
$fechas = [date('Y-m-d'), date('Y-m-d', strtotime('+1 day'))];
$horarios = [];
foreach ($fechas as $fecha) {
    foreach ($horas as $hora) {
        $sql = "SELECT COUNT(*) FROM citas WHERE id_barbero=? AND fecha=? AND hora=? AND estado <> 'cancelada'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $id_barbero, $fecha, $hora);
        $stmt->execute();
        $stmt->bind_result($existe);
        $stmt->fetch();
        $stmt->close();
        if ($existe == 0) {
            $horarios[] = [
                'fecha' => $fecha,
                'hora' => $hora
            ];
        }
    }
}
header('Content-Type: application/json');
echo json_encode($horarios);
