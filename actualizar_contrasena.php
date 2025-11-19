<?php
// Conexión
$conexion = new mysqli("localhost", "root", "vaker2003", "sys");

// Verifica conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Datos (ajústalos tú)
$id_usuario = 15; // ID del barbero a actualizar
$nueva_contrasena = "admin"; // Nueva contraseña

// Encriptar la contraseña
$hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);

// Ejecutar actualización
$sql = "UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $hash, $id_usuario);

if ($stmt->execute()) {
    echo "✅ Contraseña actualizada y encriptada correctamente.";
} else {
    echo "❌ Error al actualizar: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
