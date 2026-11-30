<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ejercicio 16 - Funciones callback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4">Ejercicio 16 - Funciones callback</h1>

        <?php

        // Incluimos la librería del ejercicio 4 para utilizar esPrimo()
        include "../ejercicio04/relacion3.php";

        // Creamos un array con los números del 1 al 100
        $numeros = range(1, 100);


        // 1. Comprobar si todos los números son positivos
        $todosPositivos = array_all($numeros, function ($numero) {

            return $numero > 0;
        });


        // 2. Comprobar si existe algún múltiplo de 5
        $hayMultiploDeCinco = array_any($numeros, function ($numero) {

            return $numero % 5 == 0;
        });


        // 3. Extraer los números primos
        $primos = array_filter($numeros, function ($numero) {

            return esPrimo($numero);
        });


        // 4. Buscar el primer número de dos cifras idénticas
        $numeroEncontrado = array_find($numeros, function ($numero) {

            return $numero >= 10 && $numero <= 99
                && intdiv($numero, 10) == $numero % 10;
        });


        // 5. Obtener el cuadrado de cada número
        $cuadrados = array_map(function ($numero) {

            return $numero * $numero;
        }, $numeros);


        // 6. Sustituir cada número por su doble
        $dobles = $numeros;

        array_walk($dobles, function (&$numero) {

            $numero = $numero * 2;
        });


        ?>

        <div class="alert alert-primary">

            <h4>1. array_all()</h4>

            <?php

            if ($todosPositivos) {
                echo "Todos los números son positivos.";
            } else {
                echo "No todos los números son positivos.";
            }

            ?>

        </div>


        <div class="alert alert-success">

            <h4>2. array_any()</h4>

            <?php

            if ($hayMultiploDeCinco) {
                echo "Existe algún múltiplo de 5.";
            } else {
                echo "No existe ningún múltiplo de 5.";
            }

            ?>

        </div>


        <div class="alert alert-warning">

            <h4>3. array_filter()</h4>

            <p>Números primos:</p>

            <?php echo implode(", ", $primos); ?>

        </div>


        <div class="alert alert-info">

            <h4>4. array_find()</h4>

            <?php

            if ($numeroEncontrado !== null) {

                echo "Primer número encontrado: " . $numeroEncontrado;
            } else {

                echo "No se ha encontrado ningún número.";
            }

            ?>

        </div>


        <div class="alert alert-secondary">

            <h4>5. array_map()</h4>

            <p>Cuadrado de los números del 1 al 100:</p>

            <?php echo implode(", ", $cuadrados); ?>

        </div>


        <div class="alert alert-danger">

            <h4>6. array_walk()</h4>

            <p>Números del 1 al 100 multiplicados por 2:</p>

            <?php echo implode(", ", $dobles); ?>

        </div>

    </div>

</body>

</html>