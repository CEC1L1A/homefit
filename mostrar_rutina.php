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

// Obtener el id del usuario desde la sesión
$usuario_id = $_SESSION['usuario_id'];

// Obtener la fecha de nacimiento y el peso del usuario
$sql_usuario = "SELECT fecha_nacimiento, peso FROM perfiles_usuario WHERE id_usuario = ?";
$stmt = $conexion->prepare($sql_usuario);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$stmt->bind_result($fecha_nacimiento, $peso);
$stmt->fetch();
$stmt->close();

// Calcular la edad del usuario
$fecha_nacimiento = new DateTime($fecha_nacimiento);
$hoy = new DateTime();
$edad = $hoy->diff($fecha_nacimiento)->y;

// Obtener los datos del formulario
$genero = $_POST['genero'];
$objetivo = $_POST['objetivo'];

// Consulta a la base de datos para obtener ejercicios según género, objetivo y edad
$sql = "SELECT ejercicio, repeticiones, series, imagen FROM ejercicios WHERE genero = ? AND objetivo = ? AND edad_min <= ? AND edad_max >= ? ORDER BY RAND() LIMIT 7";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssii", $genero, $objetivo, $edad, $edad);
$stmt->execute();
$resultado = $stmt->get_result();

// Guardar los ejercicios generados en la sesión para que puedan ser guardados después
$_SESSION['rutina_generada'] = [];
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $_SESSION['rutina_generada'][] = $fila;
    }
}
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Rutina</title>
    <link rel="icon" type="image/x-icon" href="logo.ico">
    <link rel="stylesheet" href="estilo.css">
    <style>
    .ejercicio {
        padding: 15px;
        border: 2px solid #ddd;
        border-radius: 10px;
        margin-bottom: 10px;
        transition: background 0.3s ease;
    }

    .ejercicio.completado {
        background: rgba(98, 176, 168, 0.5); /* Verde agua difuminado */
        border-color:rgb(73, 160, 151);
    }
</style>

</head>
<body>

<!-- Barra de navegación -->
<header class="header-menu">
        <nav>
            <ul>
                <li>
                    <a href="rutinas.php">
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
    <h1>Tu Rutina Personalizada</h1>
    <h2>Calentamiento</h2> <!--Video de youtube de Calentamiento-->
        <div class="video-container">
            <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/MPzfQMxrjdQ" 
            frameborder="0" allowfullscreen>
            </iframe>
        </div>

    
    <?php
    if (!empty($_SESSION['rutina_generada'])) {
        foreach ($_SESSION['rutina_generada'] as $ejercicio) {
            echo "<div class='ejercicio'>";
            echo "<img src='img/" . $ejercicio['imagen'] . "' alt='Ejercicio'>";
            echo "<div>";
            echo "<h3>" . htmlspecialchars($ejercicio['ejercicio']) . "</h3>";
            echo "<p><strong>Repeticiones:</strong> " . htmlspecialchars($ejercicio['repeticiones']) . "</p>";
            echo "<p><strong>Series:</strong> " . htmlspecialchars($ejercicio['series']) . "</p>";
            echo "</div>";

            echo "</div>";
        }
    } else {
        echo "<p>No se encontraron ejercicios para esta combinación.</p>";
    }
    ?>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".ejercicio").forEach(ejercicio => {
            ejercicio.addEventListener("click", function() {
                this.classList.toggle("completado"); // Agrega o quita el efecto
            });
        });
    });
</script>

    <h2>Estiramientos</h2> <!--Video de estiramientos después del ejercicio-->
    <div class="video-container">
        <iframe width="560" height="315" 
            src="https://www.youtube.com/embed/vKgkLQ7B7tk" 
            frameborder="0" allowfullscreen>
        </iframe>
    </div>

    <!-- Botón para guardar la rutina -->
    <form action="guardar_rutina.php" method="POST">
    <input type="submit" name="guardar_rutina" value="Guardar mi rutina" class="boton">
    </form>
</section>
    <br>
<style>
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
    background-color: #D87F20;
    color: white;
    text-decoration: none;
    font-size: 20px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
}

.boton:hover {
    background-color: #62b0a8;
}

</style>

</body>
</html>
