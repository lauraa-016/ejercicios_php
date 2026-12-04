<?php
/**
 * libreria_examen.php - Examen B
 * Funciones de los tres ejercicios del examen.
 */

/* ---------- Ejercicio 1 ---------- */
function esAnagrama(string $cadenaA, string $cadenaB, bool $ignorarEspacios = true): int
{
    if ($ignorarEspacios) {
        $cadenaA = str_replace(' ', '', $cadenaA);
        $cadenaB = str_replace(' ', '', $cadenaB);
    }

    if ($cadenaA === '' || $cadenaB === '') {
        return -1;
    }

    $letrasA = mb_str_split(mb_strtolower($cadenaA));
    $letrasB = mb_str_split(mb_strtolower($cadenaB));

    sort($letrasA);
    sort($letrasB);

    return $letrasA === $letrasB ? 1 : 0;
}

/* ---------- Ejercicio 2 ---------- */
function contarPalabras(string $texto, int $longitudMinima = 1): int
{
    $texto = trim($texto);

    if ($texto === '' || $longitudMinima < 1) {
        return -1;
    }

    $palabras = preg_split('/\s+/', $texto);

    return count(array_filter(
        $palabras,
        fn($p) => mb_strlen($p) >= $longitudMinima
    ));
}

/* ---------- Ejercicio 3 ---------- */
function desplazarLetra(string $letra, int $d): string
{
    $base = ctype_upper($letra) ? ord('A') : ord('a');
    return chr((((ord($letra) - $base + $d) % 26) + 26) % 26 + $base);
}

function cifrarCesar(string $texto, int $desplazamiento, bool $descifrar = false): string|int
{
    if ($desplazamiento < 1 || $desplazamiento > 25) {
        return -1;
    }

    if ($descifrar) {
        $desplazamiento = -$desplazamiento;
    }

    $resultado = '';
    foreach (str_split($texto) as $c) {
        $resultado .= ctype_alpha($c) ? desplazarLetra($c, $desplazamiento) : $c;
    }

    return $resultado;
}
