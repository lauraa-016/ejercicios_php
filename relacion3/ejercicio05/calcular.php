<?php

// Recogemos los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$tipoDocumento = $_POST["tipoDocumento"] ?? "";
$documento = strtoupper(trim($_POST["documento"] ?? ""));
$soporte = strtoupper(trim($_POST["soporte"] ?? ""));

// Validar el correo
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}

// Validar DNI
function validarDNI($dni)
{

    if (!preg_match("/^[0-9]{8}[A-Z]$/", $dni)) {
        return false;
    }

    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";

    $numero = substr($dni, 0, 8);

    $letra = $letras[$numero % 23];

    return $dni[8] == $letra;
}

// Validar NIE
function validarNIE($nie)
{

    if (!preg_match("/^[XYZ][0-9]{7}[A-Z]$/", $nie)) {
        return false;
    }

    $letras = "TRWAGMYFPDXBNJZSQVHLCKE";

    $numero = substr($nie, 1, 7);

    if ($nie[0] == "X") {
        $numero = "0" . $numero;
    } elseif ($nie[0] == "Y") {
        $numero = "1" . $numero;
    } else {
        $numero = "2" . $numero;
    }

    $letra = $letras[$numero % 23];

    return $nie[8] == $letra;
}


// Comprobar el documento seleccionado
if ($tipoDocumento == "dni") {

    if (!validarDNI($documento)) {
        die("El DNI no es válido.");
    }
} elseif ($tipoDocumento == "nie") {

    if (!validarNIE($documento)) {
        die("El NIE no es válido.");
    }
} elseif ($tipoDocumento == "tie") {

    if (!validarNIE($documento)) {
        die("El NIE del TIE no es válido.");
    }

    if (!preg_match("/^E[0-9]{8}$/", $soporte)) {
        die("El número de soporte del TIE no es válido.");
    }
} else {
    die("Selecciona un tipo de documento válido.");
}


// Array con la rúbrica
$rubrica = [
    "inicial" => 0.10,
    "primera" => 0.20,
    "segunda" => 0.30,
    "tercera" => 0.40
];

// Array con las notas
$notas = [
    "inicial" => filter_input(INPUT_POST, "inicial", FILTER_VALIDATE_FLOAT),
    "primera" => filter_input(INPUT_POST, "primera", FILTER_VALIDATE_FLOAT),
    "segunda" => filter_input(INPUT_POST, "segunda", FILTER_VALIDATE_FLOAT),
    "tercera" => filter_input(INPUT_POST, "tercera", FILTER_VALIDATE_FLOAT)
];

// Validar las notas
foreach ($notas as $nota) {

    if ($nota === false || $nota < 0 || $nota > 10) {
        die("Las notas deben estar entre 0 y 10.");
    }
}

// Calcular la nota final
$notaFinal = 0;

foreach ($rubrica as $clave => $peso) {

    $notaFinal += $notas[$clave] * $peso;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado de calificación</title>
</head>

<body>

    <h1>Resultado de la calificación</h1>

    <?php

    echo "Nombre: " . htmlspecialchars($nombre) . "<br>";

    echo "Correo: " . htmlspecialchars($correo) . "<br>";

    echo "Tipo de documento: " . htmlspecialchars($tipoDocumento) . "<br>";

    echo "Documento: " . htmlspecialchars($documento) . "<br>";

    if ($tipoDocumento == "tie") {
        echo "Número de soporte: " . htmlspecialchars($soporte) . "<br>";
    }

    echo "Nota final: " . number_format($notaFinal, 2) . "<br>";

    if ($notaFinal >= 5) {
        echo "La persona aprueba.";
    } else {
        echo "La persona suspende.";
    }

    ?>

</body>

</html>