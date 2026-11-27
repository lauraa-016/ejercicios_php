<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Números primos</title>
</head>

<body>

    <h1>Números primos</h1>

    <form method="POST">
        <label>Introduce un número natural:</label>
        <input type="number" name="numero" min="1" required>
        <button type="submit">Mostrar primos</button>
    </form>

    <?php

    // Comprueba si un número es primo
    function esPrimo($num)
    {

        if ($num < 2) {
            return false;
        }

        for ($i = 2; $i < $num; $i++) {

            if ($num % $i == 0) {
                return false;
            }
        }

        return true;
    }

    if (isset($_POST["numero"])) {

        $numero = (int) $_POST["numero"];

        echo "<h2>Números primos entre 1 y $numero:</h2>";

        for ($i = 1; $i <= $numero; $i++) {

            if (esPrimo($i)) {
                echo $i . " ";
            }
        }
    }

    ?>

</body>

</html>