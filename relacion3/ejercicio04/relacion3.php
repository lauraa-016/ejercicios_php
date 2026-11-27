<?php

// EJERCICIO 1: comprobar si un número es primo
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


// EJERCICIO 2: factorial con bucle
function factorial($num)
{

    $resultado = 1;

    for ($i = 1; $i <= $num; $i++) {
        $resultado *= $i;
    }

    return $resultado;
}


// EJERCICIO 2: factorial recursivo
function factorialRecursivo($num)
{

    if ($num == 0 || $num == 1) {
        return 1;
    }

    return $num * factorialRecursivo($num - 1);
}


// EJERCICIO 3: MCD iterativo
function mcdEuclides($a, $b)
{

    while ($b != 0) {

        $resto = $a % $b;

        $a = $b;
        $b = $resto;
    }

    return $a;
}


// EJERCICIO 3: MCD recursivo
function mcdEuclidesRecursivo($a, $b)
{

    if ($b == 0) {
        return $a;
    }

    return mcdEuclidesRecursivo($b, $a % $b);
}


// EJERCICIO 3: división iterativa
function divisionEuclides($a, $b)
{

    $cociente = 0;

    while ($a >= $b) {

        $a -= $b;
        $cociente++;
    }

    return [
        "cociente" => $cociente,
        "resto" => $a
    ];
}


// EJERCICIO 3: división recursiva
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
