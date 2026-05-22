// Espera a que toda la página esté cargada antes de ejecutar el código
window.onload = function () {
    // Asigna la función al clic del botón "Votar"
    document.getElementById("boto1").onclick = function () {
        // Lee el valor del campo nombre
        var nom = document.getElementById("nom").value;
        // Lee el valor seleccionado en el desplegable de puntuación
        var vot = document.getElementById("voto").value;

        // Valida que el nombre no esté vacío y que se haya elegido una puntuación
        if (nom === "" || vot === "0") {
            alert("Introdueix el nom i selecciona una puntuació.");
            return; // Para la ejecución si los datos no son válidos
        }

        // Crea el objeto para hacer la petición AJAX
        var peticio = new XMLHttpRequest();

        // Se ejecuta cada vez que cambia el estado de la petición
        peticio.onreadystatechange = function () {
            // Cuando la petición está completa y el servidor responde OK
            if (this.readyState === 4 && this.status === 200) {
                // Muestra la tabla de votos devuelta por el servidor en el div #resultat
                document.getElementById("resultat").innerHTML = this.responseText;
            }
        };

        // Prepara la petición GET enviando nombre y puntuación como parámetros en la URL
        // encodeURIComponent evita errores con caracteres especiales en el nombre
        peticio.open("GET", "pagina1.php?nom=" + encodeURIComponent(nom) + "&puntuacio=" + vot, true);

        // Envía la petición al servidor
        peticio.send();
    };
};
