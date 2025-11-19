<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.html");
    exit();
}
include 'conexion.php';

$id_admin = $_SESSION['id_usuario'];

// Agregar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_producto'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $conn->query("INSERT INTO productos (nombre, precio, descripcion) VALUES ('$nombre', '$precio', '$descripcion')");
    echo "<script>alert('Producto agregado con éxito');</script>";
}

// Editar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_producto'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $conn->query("UPDATE productos SET nombre='$nombre', precio='$precio', descripcion='$descripcion' WHERE id=$id");
    echo "<script>alert('Producto actualizado con éxito');</script>";
}

// Eliminar producto
if (isset($_GET['eliminar_producto'])) {
    $id = $_GET['eliminar_producto'];
    $conn->query("DELETE FROM productos WHERE id=$id");
    echo "<script>alert('Producto eliminado'); window.location='dashboard_admin.php';</script>";
}

// Cancelar cita
if (isset($_GET['cancelar_cita'])) {
    $id = $_GET['cancelar_cita'];
    $conn->query("DELETE FROM citas WHERE id_cita=$id");
    echo "<script>alert('Cita cancelada'); window.location='dashboard_admin.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador</title>
    <link rel="stylesheet" href="css/dashboards.css">
</head>
<body>
<div class="container">
    <h1>Panel del Administrador</h1>

    <!-- Agregar / Editar Producto -->
    <section>
        <h2><?php echo isset($_GET['editar']) ? "Editar Producto" : "Agregar Nuevo Producto"; ?></h2>
        <?php
        if (isset($_GET['editar'])) {
            $id_editar = $_GET['editar'];
            $res = $conn->query("SELECT * FROM productos WHERE id=$id_editar");
            $prod = $res->fetch_assoc();
        }
        ?>
        <form method="POST">
            <input type="hidden" name="<?php echo isset($prod) ? 'editar_producto' : 'agregar_producto'; ?>" value="1">
            <?php if (isset($prod)) echo "<input type='hidden' name='id' value='{$prod['id']}'>"; ?>
            <label>Nombre:</label>
            <input type="text" name="nombre" required value="<?php echo $prod['nombre'] ?? ''; ?>">
            <label>Precio:</label>
            <input type="number" name="precio" required step="0.01" value="<?php echo $prod['precio'] ?? ''; ?>">
            <label>Descripción:</label>
            <textarea name="descripcion" required><?php echo $prod['descripcion'] ?? ''; ?></textarea>
            <button type="submit"><?php echo isset($prod) ? "Guardar Cambios" : "Agregar Producto"; ?></button>
            <?php if (isset($prod)) echo "<a href='dashboard_admin.php'>Cancelar</a>"; ?>
        </form>
    </section>

    <!-- Lista de Productos -->
    <section>
        <h2>Lista de Productos</h2>
        <table>
            <tr><th>Nombre</th><th>Precio</th><th>Descripción</th><th>Acciones</th></tr>
            <?php
            $res = $conn->query("SELECT * FROM productos");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['nombre']}</td>
                        <td>\${$row['precio']}</td>
                        <td>{$row['descripcion']}</td>
                        <td>
                            <a href='dashboard_admin.php?editar={$row['id']}'>Editar</a> |
                            <a href='dashboard_admin.php?eliminar_producto={$row['id']}' onclick='return confirm(\"¿Eliminar producto?\")'>Eliminar</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </section>

    <!-- Lista de Citas -->
    <section>
        <h2>Citas Agendadas</h2>
        <table>
            <tr><th>Cliente</th><th>Barbero</th><th>Fecha</th><th>Hora</th><th>Servicio</th><th>Acción</th></tr>
            <?php
            $res = $conn->query("SELECT c.id_cita, 
                                        cli.nombre AS cliente, 
                                        bar.nombre AS barbero, 
                                        c.fecha, 
                                        c.hora, 
                                        s.nombre AS servicio
                                 FROM citas c
                                 JOIN usuarios cli ON c.id_cliente = cli.id_usuario
                                 JOIN usuarios bar ON c.id_barbero = bar.id_usuario
                                 JOIN servicios s ON c.id_servicio = s.id_servicio");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['cliente']}</td>
                        <td>{$row['barbero']}</td>
                        <td>{$row['fecha']}</td>
                        <td>{$row['hora']}</td>
                        <td>{$row['servicio']}</td>
                        <td><a href='dashboard_admin.php?cancelar_cita={$row['id_cita']}' onclick='return confirm(\"¿Cancelar cita?\")'>Cancelar</a></td>
                      </tr>";
            }
            ?>
        </table>
    </section>
</div>
</body>
</html>