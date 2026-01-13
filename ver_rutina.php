<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "homefit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener el id del usuario y el grupo de rutina seleccionado
$usuario_id = $_SESSION['usuario_id'];
$grupo_rutina = isset($_GET['grupo_rutina']) ? $_GET['grupo_rutina'] : '';
if (!$grupo_rutina) {
    echo "Error: Grupo de rutina no proporcionado.";
    exit();
}


// Obtener los ejercicios de la rutina seleccionada
$sql = "SELECT ejercicio, repeticiones, series, imagen FROM rutinas_guardadas 
        WHERE id_usuario = ? AND grupo_rutina = ? ORDER BY id"; // Ordenamos por id para mostrar los ejercicios en el orden correcto
$stmt = $conexion->prepare($sql);
$stmt->bind_param("is", $usuario_id, $grupo_rutina);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rutina <?php echo htmlspecialchars($grupo_rutina); ?></title>
    <link rel="icon" type="image/x-icon" href="logo.ico">
    <link rel="stylesheet" href="estilo.css">
    <style>
        .rutina {
            text-align: center;
            margin-top: 50px;
        }
        .ejercicio {
            display: flex;
            align-items: center;
            margin: 20px auto;
            padding: 10px;
            border-radius: 10px;
            background-color: #f9f9f9;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            width: 30%;
            text-align: left;
        }
        .ejercicio img {
            width: 150px;
            height: 150px;
            margin-right: 20px;
            border-radius: 10px;
        }
        .ejercicio h3 {
            margin: 0;
            color: #333;
        }
        .ejercicio p {
            margin: 5px 0;
            color: #666;
        }
        .boton {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            font-size: 18px;
            border-radius: 5px;
        }
        .boton:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<!-- Barra de navegación -->
<header class="header-menu">
        <nav>
            <ul>
                <li>
                    <a href="perfil.php">
                        <img src="img/volver.png" alt="volver">
                        <span>Volver</span>
                    </a>
                </li>
                <li>
                    <a href="cerrar_sesion.php" class="cerrar-sesion">
                        <img src="img/cerrar_sesion.png" alt="cerrar-sesión">
                        <span>Cerrar Sesión</span>
                    </a>
                </li>
            </ul>
        </nav>
 </header>

<section class="rutina">
    <h2>Rutina <?php echo htmlspecialchars($grupo_rutina); ?></h2>

    <h2>Calentamiento</h2> <!--Video de youtube de Calentamiento-->
        <div class="video-container">
            <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/MPzfQMxrjdQ" 
            frameborder="0" allowfullscreen>
            </iframe>
        </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='ejercicio'>";
            // Mostrar la imagen
            if (!empty($row['imagen'])) {
                echo "<img src='img/" . htmlspecialchars($row['imagen']) . "' alt='Imagen del ejercicio'>";
            }
            // Mostrar el ejercicio
            echo "<div>";
            echo "<h3>" . htmlspecialchars($row['ejercicio']) . "</h3>";
            echo "<p><strong>Repeticiones:</strong> " . htmlspecialchars($row['repeticiones']) . "</p>";
            echo "<p><strong>Series:</strong> " . htmlspecialchars($row['series']) . "</p>";
            echo "</div></div><hr>";
        }
    } else {
        echo "<p>No se encontraron ejercicios en esta rutina.</p>";
    }
    ?>
</section>

<h2>Estiramientos</h2> <!--Video de estiramientos después del ejercicio-->
    <div class="video-container">
        <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/vKgkLQ7B7tk" 
            frameborder="0" allowfullscreen>
        </iframe>
    </div>

<!-- Botón "Volver a Perfil" con el mismo estilo que el botón de perfil.php -->
<a href="perfil.php" class="boton">Volver a Perfil</a>

</body>
</html>
