<?php
// Incluir la conexión
include('conexion.php');

// Si el formulario fue enviado (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha_nacimiento = $_POST['fecha_nacimiento']; // Fecha de nacimiento enviada por el formulario

    // Calculando la edad
    $fecha_nacimiento = new DateTime($fecha_nacimiento);
    $fecha_actual = new DateTime();
    $edad = $fecha_nacimiento->diff($fecha_actual)->y;

    
    $id_usuario = 1; // Aquí deberías obtener el ID del usuario desde la sesión o el login

    // Actualizando la edad en la base de datos (opcional, si la guardas en la tabla perfiles_usuario)
    $sql = "UPDATE perfiles_usuario SET edad = ? WHERE id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $edad, $id_usuario);
    $stmt->execute();

    echo "Edad actualizada correctamente: " . $edad;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
</head>
<body>

    <h2>Editar perfil</h2>
    <form action="editar_perfil.php" method="POST">
        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
        <button type="submit">Actualizar Edad</button>
    </form>

</body>
</html>
