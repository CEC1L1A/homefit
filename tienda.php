<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html"); // Redirigir al inicio si no está logueado
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>
    <link rel="icon" type="image/x-icon" href="logo.jpg">

    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <!-- Barra de navegación -->
    <header class="header-menu">
    <nav>
        <ul>
            <!--<li><a href="index.html">Inicio</a></li>-->
            <li><a href="rutinas.php">Rutinas</a></li>
            <li><a href="tienda.php">Tienda</a></li>
            <li><a href="contacto.php">Contacto</a></li>
            <li><a href="perfil.php">Perfil</a></li>
            <li><a href="cerrar_sesion.php" class="cerrar-sesion">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>

    <h1>Bienvenido a nuestra Tienda</h1>
    <p>Aquí puedes encontrar suplementos y productos para tu entrenamiento.</p>
</body>
</html>