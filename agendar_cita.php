<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'cliente') {
    header('Location: login.html');
    exit();
}

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "hola1234";
$dbname = "barberia";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Mensaje de éxito o error
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cliente = $_SESSION['id_usuario'];
    $id_barbero = NULL; // Por ahora lo dejamos vacío
    $id_servicio = intval($_POST['id_servicio']);
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $estado = "pendiente";

    // Validación básica
    if (!$id_servicio || !$fecha || !$hora) {
        $mensaje = "<div style='color:#FFD700; font-weight:bold;'>¡Faltan datos para agendar la cita!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisss", $id_cliente, $id_barbero, $id_servicio, $fecha, $hora, $estado);
        if ($stmt->execute()) {
            $mensaje = "<div style='color:#5bd474; font-weight:bold;'>¡Cita agendada con éxito!</div>";
        } else {
            $mensaje = "<div style='color:#ff6961;'>Error al agendar la cita. Intenta de nuevo.</div>";
        }
        $stmt->close();
    }
}

// Obtener servicios (para el select)
$servicios = [];
$sql = "SELECT id_servicio, nombre FROM servicios";
$result = $conn->query($sql);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $servicios[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar cita - NAXO'S</title>
    <link rel="stylesheet" href="css/dashboard_cliente.css">
    <link rel="stylesheet" href="css/login_styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #151515;
            color: #fff;
            font-family: 'Poppins', Arial, sans-serif;
        }
        .agendar-container {
            background: #222;
            max-width: 400px;
            margin: 48px auto 0;
            border-radius: 22px;
            box-shadow: 0 4px 24px #00000080;
            padding: 32px 38px 22px 38px;
            text-align: center;
        }
        .agendar-container h2 {
            color: #FFD700;
            margin-bottom: 22px;
        }
        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }
        label {
            font-weight: bold;
            margin-bottom: 7px;
            display: block;
        }
        input[type="date"], input[type="time"], select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: none;
            font-size: 1rem;
            margin-top: 6px;
            background: #2c2c2c;
            color: #fff;
        }
        .btn-agendar {
            background: #FFD700;
            color: #181818;
            font-weight: bold;
            padding: 13px 34px;
            border-radius: 12px;
            font-size: 1.15rem;
            border: none;
            margin-top: 18px;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-agendar:hover {
            background: #ffe457;
        }
        .btn-cancelar {
            background: #313131;
            color: #fff;
            border: none;
            padding: 13px 24px;
            border-radius: 12px;
            margin-left: 10px;
            cursor: pointer;
        }
        .mensaje-cita {
            margin: 14px 0 6px 0;
        }
    </style>
</head>
<body>
    <div class="agendar-container">
        <h2><i class="fas fa-calendar-plus"></i> Agendar cita</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje-cita"><?= $mensaje ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label for="id_servicio">Servicio</label>
                <select name="id_servicio" id="id_servicio" required>
                    <option value="">Selecciona un servicio</option>
                    <?php foreach($servicios as $servicio): ?>
                        <option value="<?= $servicio['id_servicio'] ?>">
                            <?= htmlspecialchars($servicio['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="fecha">Fecha</label>
                <input type="date" name="fecha" id="fecha" required min="<?= date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label for="hora">Hora</label>
                <input type="time" name="hora" id="hora" required>
            </div>
            <button type="submit" class="btn-agendar"><i class="fas fa-calendar-check"></i> Agendar</button>
            <button type="button" class="btn-cancelar" onclick="window.location.href='index.php'">Cancelar</button>
        </form>
    </div>
</body>
</html>
