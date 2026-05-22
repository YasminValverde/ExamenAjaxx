// $(function) espera a que el DOM esté listo
$(function () {

    // Intercepta el envío del formulario 1 (calcular el cuadrado)
    $("#formulari1").on("submit", function (e) {
        e.preventDefault(); // Evita que el formulario recargue la página

        // Lee el número introducido en el input del formulario 1
        var numero1 = $("#numero1").val();

        // Envía el número al servidor mediante GET y espera la respuesta
        $.get("pagina1.php", { numero1: numero1 }, function (dades) {
            // Muestra el resultado (el cuadrado) devuelto por el servidor
            $("#resultat1").html("El resultado es " + dades);
        });
    });

    // Intercepta el envío del formulario 2 (calcular la raíz cuadrada)
    $("#formulari2").on("submit", function (e) {
        e.preventDefault(); // Evita que el formulario recargue la página

        // Lee el número introducido en el input del formulario 2
        var numero2 = $("#numero2").val();

        // Envía el número al servidor mediante POST y espera la respuesta
        $.post("pagina1.php", { numero2: numero2 }, function (dades) {
            // Muestra el resultado (la raíz cuadrada) devuelto por el servidor
            $("#resultat2").html("El resultado es " + dades);
        });
    });
});
