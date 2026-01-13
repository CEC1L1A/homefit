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

// Obtener el nombre y correo del usuario logueado
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT nombre, correo FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

// Si encontramos el usuario, obtenemos su nombre y correo
if ($row = $result->fetch_assoc()) {
    $nombre_usuario = $row['nombre'];
    $correo_usuario = $row['correo'];
}

$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
    <link rel="icon" type="image/x-icon" href="logo.ico">
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <!-- Barra de navegación -->
    <header class="header-menu">
        <nav>
            <ul>
                <li>
                    <a href="rutinas.php">
                        <img src="img/rutinas.png" alt="Rutinas">
                        <span>Rutinas</span>
                    </a>
                </li>
                <li>
                    <a href="perfil.php">
                        <img src="img/perfil.png" alt="Perfil">
                        <span>Perfil</span>
                    </a>
                </li>
                <li>
                    <a href="contacto.php">
                        <img src="img/contacto.png" alt="Contacto">
                        <span>Contacto</span>
                    </a>
                </li>
                <li>
                    <a href="mi_progreso.php">
                        <img src="img/progreso.png" alt="Mi Progreso">
                        <span>Mi Progreso</span>
                    </a>
                </li>
                
                    <!-- Mostrar "Mensajes" solo si el usuario es administrador -->
             <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') : ?>
                <li>
                     <a href="admin.php">
                        <img src="img/mensajes.png" alt="Mensajes">
                        <span>Mensajes</span>
                    </a>
                </li>
             <?php endif; ?>
                <li>
                    <a href="cerrar_sesion.php" class="cerrar-sesion">
                        <img src="img/cerrar_sesion.png" alt="cerrar-sesión">
                        <span>Cerrar Sesión</span>
                    </a>
                </li>
                </ul>
            </nav>
    </header>

    <h1>Contáctanos</h1>
    <p>¿Te gustaría enviarnos tus comentarios o sugerencias? ¡Hazlo aquí! 😊</p>
    
    <form action="enviar_contacto.php" method="post">
        <!-- Campos ocultos para enviar el nombre y correo automáticamente -->
        <input type="hidden" name="nombre" value="<?php echo $nombre_usuario; ?>">
        <input type="hidden" name="email" value="<?php echo $correo_usuario; ?>">
        
        <label for="mensaje">Mensaje:</label><br>
        <textarea id="mensaje" name="mensaje" rows="4" required></textarea><br><br>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>
