
<?php

// Intercambia los valores de dos variables
function swap(&$n1, &$n2)
{

    $auxiliar = $n1;

    $n1 = $n2;

    $n2 = $auxiliar;
}


// Invierte el orden de los componentes de un array
function invertirArray(&$array)
{

    $inicio = 0;

    $final = count($array) - 1;

    while ($inicio < $final) {

        // Intercambiamos los valores
        swap($array[$inicio], $array[$final]);

        $inicio++;

        $final--;
    }
}

?>