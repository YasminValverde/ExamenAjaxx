// Espera a que toda la página esté cargada
window.onload = function () {
    // Selecciona todos los enlaces <a> del menú de signos
    var link = document.querySelectorAll('a');

    // Recorre cada enlace y le asigna el evento click
    for (let i = 0; i < link.length; i++) {
        link[i].addEventListener('click', enviar);
    }

    // Función que se ejecuta al hacer clic en un enlace del menú
    function enviar(e) {
        e.preventDefault(); // Evita que el navegador cambie de página al hacer clic

        // Obtiene la URL del enlace clicado (ej: pagina1.php?cod=3)
        var url = this.href;

        // Crea el objeto para hacer la petición AJAX
        var peticio = new XMLHttpRequest();

        // Se ejecuta cada vez que cambia el estado de la petición
        peticio.onreadystatechange = function () {
            // Cuando la petición está completa y el servidor responde OK
            if (this.readyState === 4 && this.status === 200) {
                // Muestra el texto del horóscopo e imagen devueltos por el servidor
                document.getElementById("detalls").innerHTML = this.responseText;
            }
        };

        // Prepara la petición GET con la URL del enlace clicado
        peticio.open("GET", url, true);

        // Envía la petición al servidor
        peticio.send();
    }
};
