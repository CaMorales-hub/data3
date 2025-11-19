<?php
header('Content-Type: text/plain');

// Configuración de conexión
$servername = "localhost";
$username = "root";
$password = "hola1234";
$dbname = "barberia";
$port = 3306;

// Conexión
$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    http_response_code(500);
    exit("Error de conexión a la base de datos.");
}

// Recibir datos
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$correo = isset($_POST['correo']) ? trim(strtolower($_POST['correo'])) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

// Validación básica
if (!$nombre || !$correo || !$telefono || !$contrasena) {
    http_response_code(400);
    exit("Faltan datos para el registro.");
}

// Validar si el usuario ya existe
$sql = "SELECT id_usuario FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    http_response_code(409);
    exit("Ya existe una cuenta con ese correo.");
}
$stmt->close();

// Insertar usuario nuevo
$contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
$rol = 'cliente';
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, telefono, contrasena, rol) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nombre, $correo, $telefono, $contrasenaHash, $rol);

if ($stmt->execute()) {
    echo "Registro realizado con éxito.";
} else {
    http_response_code(500);
    echo "Error al registrar usuario: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
