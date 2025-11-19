<?php
session_start();
header('Content-Type: text/plain');

// Configuración de conexión
$servername = "localhost";
$username = "root";
$password = "vaker2003";
$dbname = "sys";
$port = 3306;

// Conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    http_response_code(500);
    exit("Error de conexión a la base de datos.");
}

// Recibir datos del formulario (AJAX o POST)
$email = isset($_POST['correo']) ? trim(strtolower($_POST['correo'])) : '';
$passwordInput = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

if (!$email || !$passwordInput) {
    http_response_code(400);
    exit("Faltan datos.");
}

// Buscar usuario por correo
$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Validar usuario y contraseña
if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
    if (password_verify($passwordInput, $usuario['contrasena'])) {
        // Crear variables de sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        
        // Respuesta según el rol
        echo "ok|" . $usuario['rol'];
    } else {
        http_response_code(401);
        echo "Contraseña incorrecta.";
    }
} else {
    http_response_code(404);
    echo "Usuario no registrado.";
}

$stmt->close();
$conn->close();
?>
