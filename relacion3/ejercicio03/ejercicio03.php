<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Algoritmos de Euclides</title>
</head>

<body>

    <h1>Algoritmos de Euclides</h1>

    <form method="POST">

        <label>Primer número:</label>
        <input type="number" name="num1" min="0" required>

        <br><br>

        <label>Segundo número:</label>
        <input type="number" name="num2" min="1" required>

        <br><br>

        <button type="submit">Calcular</button>

    </form>

    <?php

    // MCD mediante el algoritmo de Euclides iterativo
    function mcdEuclides($a, $b)
    {

        while ($b != 0) {

            $resto = $a % $b;

            $a = $b;
            $b = $resto;
        }

        return $a;
    }

    // MCD mediante el algoritmo de Euclides recursivo
    function mcdEuclidesRecursivo($a, $b)
    {

        if ($b == 0) {
            return $a;
        }

        return mcdEuclidesRecursivo($b, $a % $b);
    }

    // División entera mediante restas sucesivas
    function divisionEuclides($a, $b)
    {

        $cociente = 0;

        while ($a >= $b) {

            $a = $a - $b;
            $cociente++;
        }

        return [
            "cociente" => $cociente,
            "resto" => $a
        ];
    }

    // División entera mediante recursividad
    function divisionEuclidesRecursiva($a, $b)
    {

        if ($a < $b) {

            return [
                "cociente" => 0,
                "resto" => $a
            ];
        }

        $resultado = divisionEuclidesRecursiva($a - $b, $b);

        $resultado["cociente"]++;

        return $resultado;
    }

    if (isset($_POST["num1"]) && isset($_POST["num2"])) {

        $a = (int) $_POST["num1"];
        $b = (int) $_POST["num2"];

        if ($b > 0 && $a >= 0) {

            echo "<h2>MCD</h2>";

            echo "MCD iterativo: " . mcdEuclides($a, $b) . "<br>";

            echo "MCD recursivo: " . mcdEuclidesRecursivo($a, $b) . "<br>";

            echo "<h2>División entera</h2>";

            $division = divisionEuclides($a, $b);

            echo "División iterativa: Cociente = "
                . $division["cociente"]
                . ", Resto = "
                . $division["resto"] . "<br>";

            $divisionRecursiva = divisionEuclidesRecursiva($a, $b);

            echo "División recursiva: Cociente = "
                . $divisionRecursiva["cociente"]
                . ", Resto = "
                . $divisionRecursiva["resto"];
        } else {
            echo "Introduce números válidos.";
        }
    }

    ?>

</body>

</html>