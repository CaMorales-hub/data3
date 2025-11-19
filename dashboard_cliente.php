<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}
$nombre = $_SESSION['nombre'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Cliente - NAXO'S</title>
    <link rel="stylesheet" href="css/login_styles.css">
    <style>
        body {
            background: #181818;
            color: #fff;
            font-family: 'Oswald', 'Playfair Display', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .dashboard-container {
            max-width: 480px;
            margin: 50px auto;
            background: #212121;
            border-radius: 16px;
            box-shadow: 0 4px 16px #0009;
            padding: 40px 32px 32px 32px;
            text-align: center;
        }
        .dashboard-container h1 {
            margin-bottom: 12px;
            font-size: 2rem;
            color: #FFD700;
            letter-spacing: 1px;
        }
        .dashboard-container p {
            margin-bottom: 36px;
            color: #cccccc;
        }
        .dashboard-buttons {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .btn-dashboard {
            background: #FFD700;
            color: #181818;
            border: none;
            border-radius: 8px;
            padding: 16px 0;
            font-size: 1.15rem;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s;
            box-shadow: 0 2px 6px #0005;
        }
        .btn-dashboard:hover {
            background: #fff176;
        }
        .logout-link {
            margin-top: 36px;
            display: inline-block;
            color: #FFD700;
            font-size: 1rem;
            text-decoration: none;
        }
        .logout-link:hover {
            text-decoration: underline;
        }
        /* Responsive */
        @media (max-width:600px) {
            .dashboard-container { padding: 24px 5vw; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>¡Hola, <?php echo htmlspecialchars($nombre); ?>!</h1>
        <p>Bienvenido a tu panel de cliente.<br>
        ¿Qué deseas hacer hoy?</p>

        <div class="dashboard-buttons">
            <button class="btn-dashboard" onclick="window.location.href='agendar_cita.php'">
                <i class="fas fa-calendar-plus"></i> Agendar cita
            </button>
            <button class="btn-dashboard" onclick="window.location.href='mis_citas.php'">
                <i class="fas fa-calendar-alt"></i> Ver mis citas
            </button>
        </div>
        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
    </div>
    <!-- Font Awesome Icons (por si no están en login_styles.css) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
