<?php

// Si el formulario 1 envió el parámetro por GET, calcula el cuadrado
if (isset($_GET['numero1'])) {
    // pow(base, exponente) eleva el número al cuadrado (x²)
    $quadrat = pow($_GET['numero1'], 2);
    echo $quadrat; // Devuelve el resultado al navegador (lo recibe el AJAX)
}

// Si el formulario 2 envió el parámetro por POST, calcula la raíz cuadrada
if (isset($_POST['numero2'])) {
    // sqrt() calcula la raíz cuadrada del número
    $sqrt = sqrt($_POST['numero2']);
    echo $sqrt; // Devuelve el resultado al navegador (lo recibe el AJAX)
}
?>
