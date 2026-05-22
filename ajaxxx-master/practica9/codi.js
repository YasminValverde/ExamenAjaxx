// $(function) espera a que el DOM esté listo
$(function () {
    // Intercepta el envío del formulario de la encuesta
    $("#formulari").on("submit", function (e) {
        e.preventDefault(); // Evita que el formulario recargue la página

        // Lee el valor del radio button seleccionado (1=PHP, 2=ASP, 3=JSP)
        var seleccionat = $("input[name='radio']:checked").val();

        // Valida que el usuario haya seleccionado una opción
        if (!seleccionat) {
            alert("Selecciona una opció!");
            return; // Para la ejecución si no hay selección
        }

        // Hace la petición AJAX con configuración detallada usando $.ajax
        $.ajax({
            type: "GET",           // Método HTTP de la petición
            url: "pagina1.php",    // Archivo PHP que procesa la encuesta
            dataType: "html",      // Tipo de respuesta esperada (HTML con el gráfico)
            data: { preg: seleccionat }, // Envía la opción elegida como parámetro

            // Se ejecuta cuando el servidor responde correctamente
            success: function (dades) {
                // Inserta el gráfico de barras (canvas + Chart.js) devuelto por el servidor
                $("#resultat").html(dades);
            }
        });
    });
});
