
window.onload = function () {

    document.getElementById("boto").addEventListener("click", function () {
        // Crea una nueva petición AJAX
        var peticio = new XMLHttpRequest();
        // Configura la petición GET al archivo XML
        peticio.open("GET", "xml/llibres.xml", true);
        // Se ejecuta cada vez que cambia el estado de la petición
        peticio.onreadystatechange = function () {
            // Comprueba que la petición ha terminado (4) y fue exitosa (200)
            if (peticio.readyState === 4 && peticio.status === 200) {
                // Obtiene el XML de la respuesta
                var xml = peticio.responseXML;
                // Obtiene todos los elementos <seccio> del XML
                var seccions = xml.getElementsByTagName("seccio");
                // Inicia el HTML resultado con un título
                var res = "<h2>Llistat de llibres</h2>";

                // Recorre cada sección
                for (var i = 0; i < seccions.length; i++) {
                    // Añade el nombre de la sección como subtítulo y abre una lista
                    res += "<h3>" + seccions[i].getAttribute("nom") + "</h3><ul>";
                    // Obtiene todos los <llibre> dentro de esta sección
                    var llibres = seccions[i].getElementsByTagName("llibre");

                    // Recorre cada libro de la sección
                    for (var j = 0; j < llibres.length; j++) {
                        var id = llibres[j].getAttribute("id");   // ID del libro
                        var any = llibres[j].getAttribute("any"); // Año del libro
                        var titol = llibres[j].textContent;       // Título del libro
            
                        // Añade el libro como enlace con su id en data-id
                        res += '<li><a href="#" class="detall-joc" data-id="' + id + '">' + titol + ' (' + any + ')</a></li>';
                    }

                    // Cierra la lista de la sección
                    res += "</ul>";
                }

                // Inserta el HTML generado en el elemento con id "resultat"
                document.getElementById("resultat").innerHTML = res;
            }
        };
        // Envía la petición al servidor
        peticio.send();
    });
};
