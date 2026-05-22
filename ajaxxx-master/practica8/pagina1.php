<?php

// Inicializa las variables vacías por si el DNI no coincide con ninguno
$nom = '';
$cognom = '';
$direccio = '';

// Comprueba el DNI recibido por GET y asigna los datos de la persona correspondiente
if ($_GET['dni'] == '1') {
    $nom = 'Juan';
    $cognom = 'Rodriguez';
    $direccio = 'Colon 123';
}
if ($_GET['dni'] == '2') {
    $nom = 'Ana';
    $cognom = 'Maldonado';
    $direccio = 'Lima 245';
}
if ($_GET['dni'] == '3') {
    $nom = 'laura';
    $cognom = 'Pueyrredon';
    $direccio = 'Laprida 785';
}

// Crea un array asociativo con los datos de la persona
$data = [
    'nom' => $nom,
    'cognom' => $cognom,
    'direccio' => $direccio
];

// Convierte el array a formato JSON y lo devuelve al navegador
// El AJAX lo recibirá como objeto JavaScript en $.getJSON
echo json_encode($data);
?>
