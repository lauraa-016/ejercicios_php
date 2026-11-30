<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ejercicio 17 - Arrays</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4">Ejercicio 17 - Funciones avanzadas de arrays</h1>

        <?php

        include "../ejercicio04/relacion3.php";


        // Creamos el array con los números impares del 1 al 20
        $pares = array_filter(range(1, 20), function ($numero) {

            return $numero % 2 != 0;
        });


        // Creamos el array con los múltiplos de 3 entre 1 y 40
        $multiplosDeTres = array_filter(range(1, 40), function ($numero) {

            return $numero % 3 == 0;
        });


        // 1. Contar cuántos números pares hay en cada array
        $cantidadPares1 = count(array_filter($pares, function ($numero) {

            return $numero % 2 == 0;
        }));

        $cantidadPares2 = count(array_filter($multiplosDeTres, function ($numero) {

            return $numero % 2 == 0;
        }));


        // 2. Comprobar si hay algún múltiplo de 5
        $hayMultiploCinco1 = array_any($pares, function ($numero) {

            return $numero % 5 == 0;
        });

        $hayMultiploCinco2 = array_any($multiplosDeTres, function ($numero) {

            return $numero % 5 == 0;
        });


        // 3. Extraer los números primos
        $primos1 = array_filter($pares, function ($numero) {

            return esPrimo($numero);
        });

        $primos2 = array_filter($multiplosDeTres, function ($numero) {

            return esPrimo($numero);
        });


        // 4. Buscar el primer número con dos cifras idénticas
        $encontrado1 = array_find($pares, function ($numero) {

            return $numero >= 10 && $numero <= 99
                && intdiv($numero, 10) == $numero % 10;
        });

        $encontrado2 = array_find($multiplosDeTres, function ($numero) {

            return $numero >= 10 && $numero <= 99
                && intdiv($numero, 10) == $numero % 10;
        });


        // 5. Obtener el cuadrado de cada número
        $cuadrados1 = array_map(function ($numero) {

            return $numero * $numero;
        }, $pares);

        $cuadrados2 = array_map(function ($numero) {

            return $numero * $numero;
        }, $multiplosDeTres);


        // 6. Sustituir cada número por su doble
        $dobles1 = $pares;

        array_walk($dobles1, function (&$numero) {

            $numero = $numero * 2;
        });

        $dobles2 = $multiplosDeTres;

        array_walk($dobles2, function (&$numero) {

            $numero = $numero * 2;
        });


        // 7. Encontrar los valores que están en ambos arrays
        $comunes = array_intersect($pares, $multiplosDeTres);


        ?>

        <div class="alert alert-primary">

            <h4>Arrays originales</h4>

            <p>Array pares:</p>

            <?php echo implode(", ", $pares); ?>

            <p class="mt-3">Array múltiplos de tres:</p>

            <?php echo implode(", ", $multiplosDeTres); ?>

        </div>


        <div class="alert alert-success">

            <h4>1. Cantidad de números pares</h4>

            Array pares: <?php echo $cantidadPares1; ?>

            <br>

            Array múltiplos de tres: <?php echo $cantidadPares2; ?>

        </div>


        <div class="alert alert-info">

            <h4>2. array_any()</h4>

            Array pares: <?php echo $hayMultiploCinco1 ? "Sí" : "No"; ?>

            <br>

            Array múltiplos de tres: <?php echo $hayMultiploCinco2 ? "Sí" : "No"; ?>

        </div>


        <div class="alert alert-warning">

            <h4>3. array_filter() - Números primos</h4>

            <p>Array pares:</p>

            <?php echo implode(", ", $primos1); ?>

            <p>Array múltiplos de tres:</p>

            <?php echo implode(", ", $primos2); ?>

        </div>


        <div class="alert alert-secondary">

            <h4>4. array_find()</h4>

            <p>Primer array:</p>

            <?php echo $encontrado1 ?? "No encontrado"; ?>

            <p>Segundo array:</p>

            <?php echo $encontrado2 ?? "No encontrado"; ?>

        </div>


        <div class="alert alert-danger">

            <h4>5. array_map() - Cuadrados</h4>

            <p>Primer array:</p>

            <?php echo implode(", ", $cuadrados1); ?>

            <p>Segundo array:</p>

            <?php echo implode(", ", $cuadrados2); ?>

        </div>


        <div class="alert alert-primary">

            <h4>6. array_walk() - Dobles</h4>

            <p>Primer array:</p>

            <?php echo implode(", ", $dobles1); ?>

            <p>Segundo array:</p>

            <?php echo implode(", ", $dobles2); ?>

        </div>


        <div class="alert alert-success">

            <h4>7. array_intersect()</h4>

            <p>Valores que aparecen en ambos arrays:</p>

            <?php echo implode(", ", $comunes); ?>

        </div>

    </div>

</body>

</html>