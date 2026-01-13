function generarRutina() {
    // Obtener los valores de los campos
    const genero = document.getElementById("genero").value;
    const peso = document.getElementById("peso").value;
    const objetivo = document.getElementById("objetivo").value;

    // Crear un objeto con los datos del formulario
    const formData = new FormData();
    formData.append("genero", genero);
    formData.append("peso", peso);
    formData.append("objetivo", objetivo);

    // Realizar la solicitud AJAX
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "obtener_rutina.php", true);
    
    // Establecer el tipo de respuesta que esperamos
    xhr.responseType = "text"; // Aquí puedes cambiarlo a 'json' si quieres un formato JSON

    // Definir qué hacer cuando se reciba la respuesta
    xhr.onload = function () {
        if (xhr.status === 200) {
            document.getElementById("resultado").innerHTML = xhr.responseText;
        } else {
            alert("Hubo un error al generar la rutina.");
        }
    };
    
    // Enviar los datos
    xhr.send(formData);
}
