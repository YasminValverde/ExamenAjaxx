// $(function) espera a que el DOM esté listo antes de ejecutar el código
$(function () {
    // Asigna el evento click a todos los enlaces <a> del menú
    $("a").click(function (event) {
        event.preventDefault(); // Evita que el navegador navegue a la URL del enlace

        $("a").removeClass("active"); // Quita la clase "active" de todos los enlaces
        $(this).addClass("active");   // Marca el enlace clicado como activo (para el CSS)

        // Obtiene la URL del atributo href del enlace clicado
        var href = $(this).attr("href");

        // Construye un objeto URL completo para leer sus parámetros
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

    // Se dispara automáticamente cuando empieza cualquier petición AJAX
    $(document).ajaxStart(function () {
        $("#detalls").html("<img src='loading.gif'>"); // Muestra el gif de carga mientras espera
        $("#detalls").hide().fadeIn(1500);             // Hace aparecer el gif con efecto fade
    });

    // Se dispara automáticamente cuando termina cualquier petición AJAX
    $(document).ajaxStop(function () {
        $("#detalls").hide().fadeIn(1500); // Hace aparecer el contenido final con efecto fade
    });
});
