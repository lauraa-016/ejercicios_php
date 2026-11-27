<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Factorial</title>
</head>

<body>

    <h1>Cálculo del factorial</h1>

    <form method="POST">
        <label>Introduce un número:</label>
        <input type="number" name="numero" min="0" required>
        <button type="submit">Calcular</button>
    </form>

    <?php

    // Factorial utilizando un bucle
    function factorial($num)
    {

        $resultado = 1;

        for ($i = 1; $i <= $num; $i++) {
            $resultado = $resultado * $i;
        }

        return $resultado;
    }

    // Factorial utilizando recursividad
    function factorialRecursivo($num)
    {

        // Caso base
        if ($num == 0 || $num == 1) {
            return 1;
        }

        // Llamada recursiva
        return $num * factorialRecursivo($num - 1);
    }

    if (isset($_POST["numero"])) {

        $numero = (int) $_POST["numero"];

        if ($numero >= 0) {

            echo "<p>Factorial con bucle: " . factorial($numero) . "</p>";

            echo "<p>Factorial recursivo: " . factorialRecursivo($numero) . "</p>";
        } else {
            echo "El número debe ser positivo.";
        }
    }

    ?>

</body>

</html>