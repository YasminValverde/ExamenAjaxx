<?php

// Abre el archivo en modo "append" (a) para añadir sin borrar lo que ya hay
$ar = fopen("puntuacio.txt", "a") or
        die("No s'ha pogut obrir el fitxer");

// Escribe el nuevo voto como una fila HTML con el nombre y la puntuación recibidos por GET
fputs($ar, "<tr><td>" . $_GET['nom'] . "</td><td>" . $_GET['puntuacio'] . "</td></tr>");

// Cierra el archivo después de escribir
fclose($ar);

// Vuelve a abrir el archivo en modo lectura (r) para leer todos los votos guardados
$ar = fopen("puntuacio.txt", "r") or
        die("No s'ha pogut obrir el fitxer");

// Inicia la estructura HTML de la tabla con su cabecera
$tabla = "<table><thead><tr><th>Nom</th><th>Puntuació</th></tr></thead></thead><tbody>";

// Lee el archivo línea a línea hasta llegar al final
while (!feof($ar)) {
    $linea = fgets($ar);   // Lee una línea del archivo
    $tabla .= $linea;      // La añade al HTML de la tabla
}

// Cierra el cuerpo y la tabla
$tabla .= "</tbody></table>";

// Devuelve el resultado al navegador (lo recibirá el AJAX en responseText)
echo "<h6>Votació correcta !!</h6>";
echo "<h4>Resultats: </h4>";
echo $tabla;

// Cierra el archivo
fclose($ar);
?>
