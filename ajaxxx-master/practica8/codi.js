// $(function) espera a que el DOM esté listo
$(function () {
    // Asigna el evento click al botón "Enviar"
    $("#boto1").on("click", function (e) {
        e.preventDefault(); // Evita el comportamiento por defecto del botón

        // Lee el DNI introducido en el input
        var dni = $("#dni").val();

        // Hace una petición GET al servidor y espera una respuesta en formato JSON
        $.getJSON("pagina1.php", { dni: dni }, function (dades) {
            // dades es el objeto JSON devuelto por el servidor
            // Muestra el nombre, apellido y dirección de la persona encontrada
            $("#resultat").html(
                "DNI: " + dades.nom +
                "<br>Cognom: " + dades.cognom +
                "<br>Direccio: " + dades.direccio
            );
        });
    });
});
