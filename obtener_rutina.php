<?php
// Incluir la conexión a la base de datos
include 'conexion.php';  // Asegúrate de que este archivo tenga los detalles correctos de conexión

// Obtener los parámetros del GET
$genero = $_GET['genero'];
$objetivo = $_GET['objetivo'];

// Preparar la consulta según los parámetros
$sql = "SELECT * FROM ejercicios WHERE genero = ? AND objetivo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $genero, $objetivo); // 'ss' significa que los parámetros son strings

$stmt->execute();
$result = $stmt->get_result();

// Verificar si encontramos alguna rutina
if ($result->num_rows > 0) {
    // Si encontramos resultados, generamos la rutina
    while ($row = $result->fetch_assoc()) {
        // Mostrar cada ejercicio con su imagen
        echo "<div class='ejercicio'>";
        echo "<img src='" . $row['imagen'] . "' alt='" . $row['ejercicio'] . "'>";
        echo "<p><strong>Ejercicio:</strong> " . $row['ejercicio'] . "</p>";
        echo "<p><strong>Repeticiones:</strong> " . $row['repeticiones'] . "</p>";
        echo "<p><strong>Series:</strong> " . $row['series'] . "</p>";
        echo "</div>";
    }
} else {
    echo "No se encontraron rutinas para tus criterios.";
}

$stmt->close();
$conn->close();
?>

