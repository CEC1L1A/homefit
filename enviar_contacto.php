<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html"); // Redirigir al inicio si no está logueado
    exit();
}

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "homefit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer el juego de caracteres UTF-8
$conexion->set_charset("utf8mb4");


// Obtener los datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$mensaje = $_POST['mensaje'];

// Insertar el mensaje en la base de datos
$sql = "INSERT INTO mensajes_contacto (nombre, correo, mensaje, fecha) VALUES (?, ?, ?, NOW())";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("sss", $nombre, $email, $mensaje);

if ($stmt->execute()) {
    // Redirigir al perfil con mensaje de éxito
    echo "<script>alert('Tu mensaje se ha enviado correctamente. Gracias por contactarnos'); window.location.href = 'perfil.php';</script>";
} else {
    echo "<script>alert('Hubo un problema al enviar tu mensaje. Intenta nuevamente más tarde.');</script>";
}

$stmt->close();
$conexion->close();
?>
