// $(function) es el equivalente jQuery a window.onload: espera a que el DOM esté listo
$(function () {
    // Asigna el evento click a todos los enlaces <a> del menú
    $("a").click(function (event) {
        event.preventDefault(); // Evita que el navegador navegue a la URL del enlace

        $("a").removeClass("active"); // Quita la clase "active" de todos los enlaces
        $(this).addClass("active");   // Marca el enlace clicado como activo (para el CSS)

        // Obtiene la URL del atributo href del enlace clicado
        var href = $(this).attr("href");

        // Construye un objeto URL completo para poder leer sus parámetros fácilmente
        var url = new URL(href, window.location.href);

        // Extrae el parámetro "esport" de la URL (ej: "tennis" o "padel")
        var esport = url.searchParams.get("esport");

        // Extrae el parámetro "model" de la URL (ej: "1", "2" o "3")
        var model = url.searchParams.get("model");

        if (esport === "tennis") {
            // Para tenis usa GET: envía los parámetros en la URL
            $("#detalls").load("pagina1.php?esport=" + esport + "&model=" + model);
        } else {
            // Para pádel usa POST: envía los parámetros en el cuerpo de la petición
            $("#detalls").load("pagina1.php", { esport: esport, model: model });
        }
    });
});
