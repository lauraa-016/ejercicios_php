<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 14 - Funciones anónimas</title>
</head>

<body>

    <h1>Cálculos geométricos</h1>

    <form method="POST">

        <label>Introduce el radio:</label>

        <input type="number" name="radio" min="0.01" step="0.01" required>

        <button type="submit">Calcular</button>

    </form>

    <?php

    // Longitud de una circunferencia
    $circunferencia = function ($n) {

        return 2 * pi() * $n;
    };

    // Área de un círculo
    $circulo = function ($n) {

        return pi() * $n * $n;
    };

    // Volumen de una esfera
    $esfera = function ($r) {

        return (4 / 3) * pi() * $r * $r * $r;
    };

    if (isset($_POST["radio"])) {

        $radio = (float) $_POST["radio"];

        if ($radio > 0) {

            echo "<h2>Resultados</h2>";

            echo "Radio: " . $radio . "<br>";

            echo "Longitud de la circunferencia: "
                . $circunferencia($radio) . "<br>";

            echo "Área del círculo: "
                . $circulo($radio) . "<br>";

            echo "Volumen de la esfera: "
                . $esfera($radio) . "<br>";
        } else {

            echo "El radio debe ser positivo.";
        }
    }

    ?>

</body>

</html>