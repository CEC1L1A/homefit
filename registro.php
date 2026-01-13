<?php
// Incluir la conexión a la base de datos
include 'conexion.php';

// Verificar si el formulario se ha enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena']; // Aquí obtienes la contraseña del formulario
    $fecha_nacimiento = $_POST['fecha_nacimiento']; // Obtener la fecha de nacimiento

    // Encriptar la contraseña antes de guardarla
    $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

    // Preparar la consulta para insertar el nuevo usuario
    if ($stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, contrasena, fecha_nacimiento, rol) VALUES (?, ?, ?, ?, 'usuario')")) {
        // Vincular los parámetros
        $stmt->bind_param("ssss", $nombre, $correo, $contrasena_encriptada, $fecha_nacimiento);
        
        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Obtener el ID del usuario insertado
            $id_usuario = $stmt->insert_id;

            // Insertar la fecha de nacimiento en la tabla perfiles_usuario
            $stmt_perfil = $conexion->prepare("INSERT INTO perfiles_usuario (id_usuario, fecha_nacimiento) VALUES (?, ?)");
            $stmt_perfil->bind_param("is", $id_usuario, $fecha_nacimiento);
            $stmt_perfil->execute();

            // Redirigir a index.html y pasar el mensaje de éxito con query string
            header("Location: index.html?registro=exitoso");
            exit();
        } else {
            echo "<p>Error al registrar el usuario: " . $stmt->error . "</p>";
        }
        
        // Cerrar el statement
        $stmt->close();
    } else {
        echo "<p>Error en la preparación de la consulta: " . $conexion->error . "</p>";
    }
}

// Cerrar la conexión
$conexion->close();
?>
