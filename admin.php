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

// Verificar si el usuario es administrador y guardar el rol en sesión
$usuario_id = $_SESSION['usuario_id'];
$sql = "SELECT rol FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario || $usuario['rol'] !== 'administrador') {
    header("Location: perfil.php"); // Si no es administrador, redirigir a perfil
    exit();
}

// Guardar el rol en sesión (esto corrige el problema del menú)
$_SESSION['rol'] = $usuario['rol'];

// Obtener los mensajes de los usuarios
$sql = "SELECT nombre, correo, mensaje, fecha FROM mensajes_contacto ORDER BY fecha DESC";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$mensajes = [];
while ($row = $result->fetch_assoc()) {
    $mensajes[] = $row;
}

$conexion->close();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensajes de Usuarios - Administrador</title>
    <link rel="icon" type="image/x-icon" href="logo.ico">
    <link rel="stylesheet" href="estilo.css?ver=<?php echo time(); ?>">
    </head>
<body>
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

    <section class="admin-container">
        <h1>Mensajes de los Usuarios</h1>

        <?php if (count($mensajes) > 0): ?>
            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                </tr>
                <?php foreach ($mensajes as $mensaje): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($mensaje['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($mensaje['correo']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?></td>
                        <td><?php echo htmlspecialchars($mensaje['fecha']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No hay mensajes aún.</p>
        <?php endif; ?>
    </section>
</body>
</html>

