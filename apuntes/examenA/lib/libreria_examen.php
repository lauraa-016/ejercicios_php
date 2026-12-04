<?php
/**
 * libreria_examen.php - Examen A
 * Funciones de los tres ejercicios del examen.
 */

/* ---------- Ejercicio 1 ---------- */
function contarCaracter(string $texto, string $caracter, bool $caseSensitive = true): int
{
    if (mb_strlen($caracter) !== 1) {
        return -1;
    }

    if (!$caseSensitive) {
        $texto = mb_strtolower($texto);
        $caracter = mb_strtolower($caracter);
    }

    return mb_substr_count($texto, $caracter);
}

/* ---------- Ejercicio 2 ---------- */
function mediaNumeros(string $lista, int $decimales = 2): float
{
    $partes = array_map('trim', explode(',', $lista));
    $suma = 0;

    foreach ($partes as $p) {
        if (!ctype_digit($p) || (int)$p < 1) {
            return -1;
        }
        $suma += (int)$p;
    }

    return round($suma / count($partes), $decimales);
}

/* ---------- Ejercicio 3 ---------- */
function letraDNI(int $numero): string
{
    return "TRWAGMYFPDXBNJZSQVHLCKE"[$numero % 23];
}

function validarDNI(string $dni, bool $admitirMinusculas = false): int
{
    if (!$admitirMinusculas && $dni !== strtoupper($dni)) {
        return -1;
    }

    $dni = strtoupper($dni);

    if (!preg_match('/^(\d{8})([A-Z])$/', $dni, $m)) {
        return -1;
    }

    return letraDNI((int)$m[1]) === $m[2] ? 1 : 0;
}
