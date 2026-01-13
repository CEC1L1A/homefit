<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

// Configurar zona horaria para evitar desfases
date_default_timezone_set('America/Mexico_City');

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "homefit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Procesar el formulario para agregar el peso
if (isset($_POST['guardar_peso'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $peso = $_POST['peso'];
    $fecha = date('Y-m-d');  // Fecha actual corregida

    // Verificar si ya existe un registro para la fecha
    $sql = "SELECT id FROM progreso_peso WHERE id_usuario = ? AND fecha = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $fecha);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Actualizar si ya existe
        $sql = "UPDATE progreso_peso SET peso = ? WHERE id_usuario = ? AND fecha = ?";
        $stmt_update = $conexion->prepare($sql);
        $stmt_update->bind_param("dis", $peso, $usuario_id, $fecha);
        $stmt_update->execute();
        $stmt_update->close();
    } else {
        // Insertar nuevo registro
        $sql = "INSERT INTO progreso_peso (id_usuario, fecha, peso) VALUES (?, ?, ?)";
        $stmt_insert = $conexion->prepare($sql);
        $stmt_insert->bind_param("isd", $usuario_id, $fecha, $peso);
        $stmt_insert->execute();
        $stmt_insert->close();
    }

    $stmt->close();
}

// Obtener historial de peso
$sql = "SELECT fecha, peso FROM progreso_peso WHERE id_usuario = ? ORDER BY fecha ASC";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();

$peso_data = [];
$fechas_formateadas = [];
$peso_valores = [];

while ($row = $result->fetch_assoc()) {
    // Se usa el formato correcto para evitar que la fecha salga con desfase
    $fechas_formateadas[] = date('d-m-Y', strtotime($row['fecha'])); 
    $peso_valores[] = $row['peso'];
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Progreso</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="header-menu">
    <nav>
        <ul>
            <li><a href="rutinas.php"><img src="img/rutinas.png" alt="Rutinas"><span>Rutinas</span></a></li>
            <li><a href="perfil.php"><img src="img/perfil.png" alt="Perfil"><span>Perfil</span></a></li>
            <li><a href="contacto.php"><img src="img/contacto.png" alt="Contacto"><span>Contacto</span></a></li>
            <li><a href="mi_progreso.php"><img src="img/progreso.png" alt="Mi Progreso"><span>Mi Progreso</span></a></li>
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'administrador') : ?>
                <li><a href="admin.php"><img src="img/mensajes.png" alt="Mensajes"><span>Mensajes</span></a></li>
            <?php endif; ?>
            <li><a href="cerrar_sesion.php" class="cerrar-sesion"><img src="img/cerrar_sesion.png" alt="cerrar-sesión"><span>Cerrar Sesión</span></a></li>
        </ul>
    </nav>
</header>

<section class="rutina-container">
    <h1>Mi Progreso de Peso</h1>

    <form method="POST" class="formulario-peso">
        <label for="peso">Peso actual:</label>
        <input type="number" step="0.01" name="peso" id="peso" required>
        <button type="submit" name="guardar_peso">Guardar</button>
    </form>

    <div class="grafica-container">
        <h2>Gráfica de Progreso</h2>
        <canvas id="graficoProgreso"></canvas>
    </div>
</section>

<script>
    // Corrige posibles desfases de fecha en la gráfica
    const fechasCorregidas = <?php echo json_encode($fechas_formateadas); ?>.map(fecha => {
        let partes = fecha.split("-"); // "DD-MM-YYYY"
        let fechaObj = new Date(partes[2], partes[1] - 1, partes[0]); 
        return fechaObj.toLocaleDateString("es-ES"); 
    });

    // Datos de la gráfica
    const data = {
        labels: fechasCorregidas,
        datasets: [{
            label: 'Peso (kg)',
            data: <?php echo json_encode($peso_valores); ?>,
            fill: false,
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.1
        }]
    };

    const config = {
        type: 'line',
        data: data,
        options: {
            scales: {
                y: {
                    beginAtZero: false
                }
            }
        }
    };

    new Chart(document.getElementById('graficoProgreso'), config);
</script>

<style>
    .rutina-container {
        text-align: center;
        margin-top: 50px;
    }

    .formulario-peso {
        display: inline-block;
        padding: 20px;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
    }

    .formulario-peso label {
        font-weight: bold;
    }

    .formulario-peso input, .formulario-peso button {
        width: 100%;
        padding: 8px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .formulario-peso button {
        background-color: #D87F20;
        color: white;
        border: none;
        cursor: pointer;
    }

    .formulario-peso button:hover {
        background-color: #62b0a8;
    }

    .grafica-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        max-width: 600px;
        margin: 30px auto;
    }

    canvas {
        margin-top: 30px;
        max-width: 90%;
        height: 300px !important;
    }
</style>

</body>
</html>
