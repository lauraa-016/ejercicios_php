<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 15 - Funciones arrow</title>
</head>

<body>

    <h1>Funciones arrow y estructuras de control</h1>

    <?php

    // Función flecha: longitud de una circunferencia
    $circunferencia = fn($n) => 2 * pi() * $n;

    // Función flecha: área de un círculo
    $circulo = fn($n) => pi() * $n * $n;

    // Función flecha: volumen de una esfera
    $esfera = fn($r) => (4 / 3) * pi() * $r * $r * $r;


    // Probamos las funciones con un radio de 5
    $radio = 5;

    echo "<h2>Funciones arrow</h2>";

    echo "Radio: " . $radio . "<br>";

    echo "Longitud de la circunferencia: "
        . $circunferencia($radio) . "<br>";

    echo "Área del círculo: "
        . $circulo($radio) . "<br>";

    echo "Volumen de la esfera: "
        . $esfera($radio) . "<br>";


    // Ejemplo utilizando switch
    $dia = 3;

    echo "<h2>Ejemplo de switch</h2>";

    switch ($dia) {

        case 1:
            $resultadoSwitch = "Lunes";
            break;

        case 2:
            $resultadoSwitch = "Martes";
            break;

        case 3:
            $resultadoSwitch = "Miércoles";
            break;

        case 4:
            $resultadoSwitch = "Jueves";
            break;

        case 5:
            $resultadoSwitch = "Viernes";
            break;

        default:
            $resultadoSwitch = "Día no válido";
    }

    echo $resultadoSwitch . "<br>";


    // Ejemplo utilizando match
    $resultadoMatch = match ($dia) {

        1 => "Lunes",
        2 => "Martes",
        3 => "Miércoles",
        4 => "Jueves",
        5 => "Viernes",

        default => "Día no válido"
    };

    echo "<h2>Ejemplo de match</h2>";

    echo $resultadoMatch;

    ?>

</body>

</html>