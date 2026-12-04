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
check('contarCaracter Banana a',        contarCaracter('Banana', 'a'), 3);
check('contarCaracter Banana A',        contarCaracter('Banana', 'A'), 0);
check('contarCaracter Banana A false',  contarCaracter('Banana', 'A', false), 3);
check('contarCaracter 2 caracteres',    contarCaracter('Banana', 'ab'), -1);
check('contarCaracter vacio',           contarCaracter('Banana', ''), -1);

// Ejercicio 2
check('media 4,7,10 dec 0',  mediaNumeros('4, 7, 10', 0), 7.0);
check('media 1,2',           mediaNumeros('1,2'), 1.5);
check('media 1,2 dec 0',     mediaNumeros('1,2', 0), 2.0);
check('media vacia',         mediaNumeros(''), -1.0);
check('media negativo',      mediaNumeros('3,-4'), -1.0);
check('media letra',         mediaNumeros('3,a'), -1.0);
check('media cero',          mediaNumeros('0,2'), -1.0);

// Ejercicio 3
check('letraDNI 12345678',   letraDNI(12345678), 'Z');
check('DNI valido',          validarDNI('12345678Z'), 1);
check('DNI minuscula no',    validarDNI('12345678z'), -1);
check('DNI minuscula si',    validarDNI('12345678z', true), 1);
check('DNI letra mala',      validarDNI('12345678A'), 0);
check('DNI corto',           validarDNI('1234567Z'), -1);
check('DNI sin letra',       validarDNI('123456789'), -1);

echo $fallos === 0 ? "\nTodo correcto\n" : "\n$fallos fallo(s)\n";
