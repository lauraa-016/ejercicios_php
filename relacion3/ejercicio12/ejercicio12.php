<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12 - Ordenación burbuja</title>
</head>

<body>

    <h1>Ordenación por el método de la burbuja</h1>

    <?php

    // Ordena un array utilizando el método de la burbuja
    function ordenarBurbuja(&$array)
    {

        $longitud = count($array);

        for ($i = 0; $i < $longitud - 1; $i++) {

            for ($j = 0; $j < $longitud - 1 - $i; $j++) {

                if ($array[$j] > $array[$j + 1]) {

                    // Intercambiamos los valores
                    $auxiliar = $array[$j];

                    $array[$j] = $array[$j + 1];

                    $array[$j + 1] = $auxiliar;
                }
            }
        }
    }

    // Array de nombres del enunciado
    $datos = [
        'Pérez',
        'García',
        'López',
        'Márquez',
        'Álvarez',
        'Domínguez',
        'Ruíz',
        'Díaz'
    ];

    echo "<h2>Array de strings</h2>";

    echo "Antes de ordenar:<br>";

    print_r($datos);

    ordenarBurbuja($datos);

    echo "<br><br>Después de ordenar:<br>";

    print_r($datos);


    // Probamos también con números
    $numeros = [8, 3, 9, 1, 5, 2, 7, 4];

    echo "<h2>Array de números</h2>";

    echo "Antes de ordenar:<br>";

    print_r($numeros);

    ordenarBurbuja($numeros);

    echo "<br><br>Después de ordenar:<br>";

    print_r($numeros);

    ?>

</body>

</html>