<?php
$servidor = "localhost";
$usuario = "root";
$clave = ""; // Si usas contraseña, colócala aquí
$base_datos = "homefit";

// Crear la conexión
$conexion = new mysqli($servidor, $usuario, $clave, $base_datos);

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
