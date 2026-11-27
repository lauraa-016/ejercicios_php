<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7 - Fecha y hora</title>
</head>

<body>

    <h1>Funciones de fecha y hora</h1>

    <?php

    // Establecemos la zona horaria
    date_default_timezone_set("Europe/Madrid");

    // Devuelve el nombre del día en español
    function nombreDia($numero)
    {

        $dias = [
            "domingo",
            "lunes",
            "martes",
            "miércoles",
            "jueves",
            "viernes",
            "sábado"
        ];

        return $dias[$numero];
    }

    // Devuelve el nombre del mes en español
    function nombreMes($numero)
    {

        $meses = [
            1 => "enero",
            2 => "febrero",
            3 => "marzo",
            4 => "abril",
            5 => "mayo",
            6 => "junio",
            7 => "julio",
            8 => "agosto",
            9 => "septiembre",
            10 => "octubre",
            11 => "noviembre",
            12 => "diciembre"
        ];

        return $meses[$numero];
    }

    // Fecha actual
    $dia = date("w");
    $numeroDia = date("d");
    $mes = date("n");
    $anio = date("Y");

    echo "<h2>Fecha actual</h2>";

    echo nombreDia($dia) . ", " . $numeroDia . " de "
        . nombreMes($mes) . " de " . $anio . "<br>";

    // Hora actual
    echo "<h2>Hora actual</h2>";

    echo date("H:i:s") . "<br>";

    // Diferentes formatos
    echo "<h2>Otros formatos</h2>";

    echo "Formato día/mes/año: " . date("d/m/Y") . "<br>";

    echo "Año: " . date("Y") . "<br>";

    echo "Mes: " . date("m") . "<br>";

    echo "Día: " . date("d") . "<br>";

    echo "Timestamp actual: " . time() . "<br>";

    // Utilizar strtotime
    $manana = strtotime("+1 day");

    echo "<h2>Mañana</h2>";

    echo date("d/m/Y", $manana) . "<br>";

    // Aritmética de fechas con DateTime
    echo "<h2>Aritmética de fechas</h2>";

    $fecha = new DateTime();

    echo "Fecha actual: " . $fecha->format("d/m/Y") . "<br>";

    $fecha->modify("+7 days");

    echo "Dentro de 7 días: " . $fecha->format("d/m/Y") . "<br>";

    $fecha->modify("-2 months");

    echo "Dos meses antes: " . $fecha->format("d/m/Y") . "<br>";

    ?>

</body>

</html>