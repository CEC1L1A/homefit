<?php
// Iniciar sesión al principio del archivo
session_start(); 

// Incluir la conexión a la base de datos
include 'conexion.php';

// Verificar si el formulario de inicio de sesión se ha enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Preparar la consulta para buscar al usuario por su correo
    if ($stmt = $conexion->prepare("SELECT id, nombre, contrasena, rol FROM usuarios WHERE correo = ?")) {
        // Vincular el parámetro
        $stmt->bind_param("s", $correo);

        // Ejecutar la consulta
        $stmt->execute();

        // Guardar el resultado de la consulta
        $stmt->store_result();

        // Verificar si el usuario existe
        if ($stmt->num_rows > 0) {
            // Obtener el resultado
            $stmt->bind_result($id_usuario, $nombre, $contrasena_encriptada, $rol);
            $stmt->fetch();

            // Verificar si la contraseña ingresada es correcta
            if (password_verify($contrasena, $contrasena_encriptada)) {
                // Contraseña correcta, almacenar los datos en la sesión
                $_SESSION['usuario_id'] = $id_usuario;
                $_SESSION['usuario_nombre'] = $nombre;
                $_SESSION['usuario_rol'] = $rol; // Guardamos el rol en la sesión

                // Redirigir al administrador a admin.php, sino redirigir al perfil
                if ($rol == 'administrador') {
                    header("Location: admin.php");
                } else {
                    header("Location: perfil.php");
                }
                exit;
            } else {
                echo "Contraseña incorrecta.";
            }
        } else {
            echo "Correo no registrado.";
        }

        // Cerrar el statement
        $stmt->close();
    } else {
        echo "Error en la consulta: " . $conexion->error;
    }
}

// Cerrar la conexión
$conexion->close();
?>
