<?php
// Ejecutar desde consola:  php tests/tests.php
require_once __DIR__ . '/../lib/libreria_examen.php';

$fallos = 0;
function check($nombre, $obtenido, $esperado)
{
    global $fallos;
    if ($obtenido === $esperado) {
        echo "OK    $nombre\n";
    } else {
        $fallos++;
        echo "FALLO $nombre -> obtenido " . var_export($obtenido, true)
           . ", esperado " . var_export($esperado, true) . "\n";
    }
}

// Ejercicio 1
check('anagrama Roma Amor',          esAnagrama('Roma', 'Amor'), 1);
check('anagrama con espacios true',  esAnagrama('dormitory', 'dirty room'), 1);
check('anagrama con espacios false', esAnagrama('dormitory', 'dirty room', false), 0);
check('no anagrama',                 esAnagrama('abc', 'abd'), 0);
check('cadena vacia',                esAnagrama('', 'abc'), -1);
check('solo espacios (true)',        esAnagrama(' ', 'a'), -1);
check('solo espacios (false)',       esAnagrama(' ', 'a', false), 0);

// Ejercicio 2
check('palabras min 4',      contarPalabras('hola que tal', 4), 1);
check('palabras varios esp', contarPalabras('hola   que  tal'), 3);
check('palabras vacio',      contarPalabras('   '), -1);
check('palabras min 0',      contarPalabras('hola', 0), -1);
check('palabras min 5',      contarPalabras('hola', 5), 0);

// Ejercicio 3
check('desplazarLetra Z+1',  desplazarLetra('Z', 1), 'A');
check('desplazarLetra a-1',  desplazarLetra('a', -1), 'z');
check('cifrar',              cifrarCesar('Hola, Zeta', 3), 'Krod, Chwd');
check('descifrar',           cifrarCesar('Krod, Chwd', 3, true), 'Hola, Zeta');
check('desplazamiento 0',    cifrarCesar('Hola', 0), -1);
check('desplazamiento 26',   cifrarCesar('Hola', 26), -1);

echo $fallos === 0 ? "\nTodo correcto\n" : "\n$fallos fallo(s)\n";
