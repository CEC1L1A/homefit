<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Rutina</title>
    <link rel="icon" type="image/x-icon" href="logo.ico">
    <link rel="stylesheet" href="estilo.css">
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

<section class="rutina-container">
    <h1>Generar Rutina Personalizada</h1>
    
    <form action="mostrar_rutina.php" method="POST">
        <label for="genero">Selecciona tu género:</label>
        <select name="genero" required>
            <option value="hombre">Hombre</option>
            <option value="mujer">Mujer</option>
        </select>

        <label for="peso">Ingresa tu peso (kg):</label>
        <input type="number" name="peso" min="50" max="110" required>

        <label for="objetivo">Selecciona tu objetivo:</label>
        <select name="objetivo" required>
            <option value="perder-grasa">Perder Grasa</option>
            <option value="ganar-musculo">Ganar Músculo</option>
            <option value="tonificar">Tonificar</option>
        </select>

        <br><br>
        <input type="submit" value="Generar Rutina">
    </form>
</section>

<style>
    .rutina-container {
        text-align: center;
        margin-top: 50px;
    }
    form {
        display: inline-block;
        text-align: left;
        padding: 20px;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    }
    input, select {
        width: 100%;
        padding: 8px;
        margin: 5px 0;
    }
    input[type="submit"] {
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #0056b3;
    }
</style>

</body>
</html>
