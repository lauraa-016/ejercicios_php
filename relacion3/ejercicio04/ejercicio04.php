<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 - Librería</title>
</head>

<body>

    <h1>Prueba de la librería relacion3.php</h1>

    <?php

    // Incluimos la librería
    include "relacion3.php";

    // Probamos la función de números primos
    echo "<h2>Números primos</h2>";

    for ($i = 1; $i <= 20; $i++) {

        if (esPrimo($i)) {
            echo $i . " ";
        }
    }

    // Probamos el factorial
    echo "<h2>Factorial</h2>";

    echo "Factorial de 5: " . factorial(5) . "<br>";

    echo "Factorial recursivo de 5: " . factorialRecursivo(5) . "<br>";

    // Probamos el MCD
    echo "<h2>MCD</h2>";

    echo "MCD de 24 y 18: " . mcdEuclides(24, 18) . "<br>";

    echo "MCD recursivo: " . mcdEuclidesRecursivo(24, 18) . "<br>";

    // Probamos la división
    echo "<h2>División</h2>";

    $resultado = divisionEuclides(20, 3);

    echo "Cociente: " . $resultado["cociente"] . "<br>";
    echo "Resto: " . $resultado["resto"] . "<br>";

    ?>

</body>

</html>