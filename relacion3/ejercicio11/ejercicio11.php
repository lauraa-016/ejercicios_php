<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11 - Swap</title>
</head>

<body>

    <h1>Intercambiar e invertir arrays</h1>

    <?php

    // Incluimos la librería
    include "functionsRel3.php";

    // Probamos la función swap
    $numero1 = 10;
    $numero2 = 20;

    echo "<h2>Función swap</h2>";

    echo "Antes: $numero1 y $numero2<br>";

    swap($numero1, $numero2);

    echo "Después: $numero1 y $numero2<br>";

    // Probamos la función invertirArray
    $numeros = [1, 2, 3, 4, 5, 6];

    echo "<h2>Invertir array</h2>";

    echo "Array original: ";

    print_r($numeros);

    invertirArray($numeros);

    echo "<br>Array invertido: ";

    print_r($numeros);

    ?>

</body>

</html>