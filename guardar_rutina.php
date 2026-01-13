<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit();
}

// Verificar si se presionó el botón de guardar rutina
if (isset($_POST['guardar_rutina']) && !empty($_SESSION['rutina_generada'])) {

    // Conectar a la base de datos
    $conexion = new mysqli("localhost", "root", "", "homefit");

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $usuario_id = $_SESSION['usuario_id'];
    $fecha = date('Y-m-d');

    // Obtener el último grupo_rutina del usuario
    $sql_grupo = "SELECT MAX(grupo_rutina) FROM rutinas_guardadas WHERE id_usuario = ?";
    $stmt_grupo = $conexion->prepare($sql_grupo);
    $stmt_grupo->bind_param("i", $usuario_id);
    $stmt_grupo->execute();
    $stmt_grupo->bind_result($ultimo_grupo);
    $stmt_grupo->fetch();
    $stmt_grupo->close();

    // Si no hay registros previos, comenzamos en 1, si hay, sumamos 1
    $nuevo_grupo = ($ultimo_grupo === NULL) ? 1 : $ultimo_grupo + 1;

    // Insertar cada ejercicio en la base de datos con el mismo grupo_rutina
    foreach ($_SESSION['rutina_generada'] as $ejercicio) {
        $sql_insertar = "INSERT INTO rutinas_guardadas (id_usuario, grupo_rutina, ejercicio, repeticiones, series, imagen, fecha) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_insertar = $conexion->prepare($sql_insertar);
        $stmt_insertar->bind_param("iississ", $usuario_id, $nuevo_grupo, $ejercicio['ejercicio'], $ejercicio['repeticiones'], $ejercicio['series'], $ejercicio['imagen'], $fecha);
        $stmt_insertar->execute();
    }

    // Cerrar conexión
    $conexion->close();

    // Limpiar la sesión para que no se vuelva a guardar la misma rutina más de una vez
    unset($_SESSION['rutina_generada']);

    // Redirigir al usuario a su perfil o una página de confirmación
    header("Location: perfil.php?mensaje=rutina_guardada");
    exit();
} else {
    // Si no se presionó el botón correctamente, redirigir a la página de rutinas
    header("Location: rutinas.php");
    exit();
}
?>

