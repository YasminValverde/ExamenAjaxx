<?php

// Recoge la opción votada enviada por GET (1=PHP, 2=ASP, 3=JSP)
$preg = $_GET['preg'];

// Datos de conexión a la base de datos MySQL
$host = "localhost";
$user = "cfgs";
$pw = "sol19";
$db = "cfgs";

// Crea la conexión a la base de datos
$conexio = new mysqli($host, $user, $pw, $db);

// Comprueba si la conexión ha fallado y para la ejecución si hay error
if ($conexio->connect_error) {
    printf("Connexió fallida: %s", $conexio->connect_error);
    exit();
}

// Incrementa en 1 el contador de la opción votada en la tabla "enquesta"
if ($preg == 1) {
    // Suma 1 al campo pregunta1 (PHP)
    $conexio->query("update enquesta set pregunta1=pregunta1+1 where codi=1") || die("Error al actualitzar dades");
} elseif ($preg == 2) {
    // Suma 1 al campo pregunta2 (ASP)
    $conexio->query("update enquesta set pregunta2=pregunta2+1 where codi=1") || die("Error al actualitzar dadess");
} elseif ($preg == 3) {
    // Suma 1 al campo pregunta3 (JSP)
    $conexio->query("update enquesta set pregunta3=pregunta3+1 where codi=1") || die("Error al actualitzar dades");
} else {
    die("selecció enquesta incorrecta!!");
}

// Consulta los votos actuales de las 3 opciones para mostrarlos en el gráfico
$consulta = $conexio->query("SELECT * FROM enquesta WHERE codi=1");

// Obtiene la fila como objeto para acceder a sus campos con ->
$reg = $consulta->fetch_object();

// Devuelve al navegador un <canvas> con el gráfico de barras usando Chart.js
// Los datos del gráfico son los votos actuales de cada opción ($reg->pregunta1, etc.)
echo "<canvas id='myChart' class='chart'></canvas>
        <script>
            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',  // Tipo de gráfico: barras
                data: {
                    labels: ['PHP', 'ASP', 'JSP'], // Etiquetas del eje X
                    datasets: [{
                        label: 'Resultats',
                        data: [$reg->pregunta1,$reg->pregunta2,$reg->pregunta3], // Votos de cada opción
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255,99,132,1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            display: true,
                            scaleLabel: {
                                display: true,
                                labelString: 'Número de vots' // Etiqueta del eje Y
                            },
                            ticks: {
                                beginAtZero: true // El eje Y empieza desde 0
                            }
                        }]
                    },
                    responsive: true,           // El gráfico se adapta al tamaño de la pantalla
                    maintainAspectRatio: false   // No mantiene proporción fija de aspecto
                }
            });
        </script>";
?>
