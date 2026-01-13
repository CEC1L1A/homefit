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

// Obtener el id del usuario
$usuario_id = $_SESSION['usuario_id'];

// Obtener el nombre del usuario
$sql = "SELECT nombre FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

$nombre_usuario = $usuario ? $usuario['nombre'] : 'Usuario';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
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


<!-- Agregar FontAwesome para los iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


<section class="perfil-container">
    <h1>Bienvenido/a  <?php echo htmlspecialchars($nombre_usuario); ?> </h1>
    <p>El ejercicio es una parte fundamental de una vida saludable. No solo te ayuda a mantenerte en forma, sino que también mejora tu estado de ánimo y energía.</p>
    
    <img src="img/grupo.jpg" alt="Imagen motivacional de ejercicio" class="imagen-motivacional">

    <br><br>

    <a href="rutinas.php" class="boton">Generar Rutina Personalizada</a>
</section>

<?php
// Obtener las fechas únicas de las rutinas del usuario
$sql = "SELECT DISTINCT grupo_rutina FROM rutinas_guardadas WHERE id_usuario = ? ORDER BY grupo_rutina DESC";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<br>
<h2>Mis Rutinas Guardadas</h2>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $grupo_rutina = $row['grupo_rutina'];
        echo "<button onclick=\"window.location.href='ver_rutina.php?grupo_rutina=" . $grupo_rutina . "'\">Rutina de $grupo_rutina</button><br>";
    }
} else {
    echo "<p>No tienes rutinas guardadas.</p>";
}
?>

<script>
function verRutina(fecha) {
    window.location.href = "ver_rutina.php?fecha=" + fecha;
}
</script>

<style>
    .perfil-container {
        text-align: center;
        margin-top: 50px;
    }
    .imagen-motivacional {
        width: 60%;
        max-width: 600px;
        border-radius: 10px;
        box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    }
    .boton {
        display: inline-block;
        padding: 5px 10px;
        background-color: #D87F20 ;
        color: white;
        text-decoration: none;
        font-size: 18px;
        border-radius: 5px;
    }
    .boton:hover {
        background-color: #62b0a8;
    }
</style>

</body>
</html>
