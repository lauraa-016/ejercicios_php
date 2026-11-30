<?php

// Recogemos los datos del formulario
$nombre = trim(filter_input(INPUT_POST, "nombre", FILTER_UNSAFE_RAW) ?? "");

$correo = trim(filter_input(INPUT_POST, "correo", FILTER_UNSAFE_RAW) ?? "");


// Comprobamos que el nombre no esté vacío
if ($nombre == "") {

    die("Debes introducir un nombre.");
}


// Comprobamos el formato del nombre
if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ ]+$/u", $nombre)) {

    die("El nombre contiene caracteres no permitidos.");
}


// Validamos el correo electrónico
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

    die("El correo electrónico no es válido.");
}


// Recogemos y validamos las notas
$inicial = filter_input(INPUT_POST, "inicial", FILTER_VALIDATE_FLOAT);

$primera = filter_input(INPUT_POST, "primera", FILTER_VALIDATE_FLOAT);

$segunda = filter_input(INPUT_POST, "segunda", FILTER_VALIDATE_FLOAT);

$tercera = filter_input(INPUT_POST, "tercera", FILTER_VALIDATE_FLOAT);


// Guardamos las notas en un array
$notas = [
    "inicial" => $inicial,
    "primera" => $primera,
    "segunda" => $segunda,
    "tercera" => $tercera
];


// Comprobamos que las notas sean válidas
foreach ($notas as $nota) {

    if ($nota === false || $nota === null) {

        die("Todas las notas deben ser números válidos.");
    }

    if ($nota < 0 || $nota > 10) {

        die("Las notas deben estar entre 0 y 10.");
    }
}


// Array con la rúbrica
$rubrica = [
    "inicial" => 0.10,
    "primera" => 0.20,
    "segunda" => 0.30,
    "tercera" => 0.40
];


// Calculamos la nota final
$notaFinal = 0;

foreach ($rubrica as $clave => $peso) {

    $notaFinal = $notaFinal + ($notas[$clave] * $peso);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultado de calificación</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-body">

                <h1 class="mb-4">Resultado de la calificación</h1>

                <?php

                // Mostramos los datos de forma segura
                echo "<p><strong>Nombre:</strong> "
                    . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8')
                    . "</p>";

                echo "<p><strong>Correo:</strong> "
                    . htmlspecialchars($correo, ENT_QUOTES, 'UTF-8')
                    . "</p>";

                echo "<p><strong>Nota inicial:</strong> " . $inicial . "</p>";

                echo "<p><strong>Primera nota:</strong> " . $primera . "</p>";

                echo "<p><strong>Segunda nota:</strong> " . $segunda . "</p>";

                echo "<p><strong>Tercera nota:</strong> " . $tercera . "</p>";

                echo "<h3>Nota final: "
                    . number_format($notaFinal, 2)
                    . "</h3>";


                // Comprobamos si la persona aprueba
                if ($notaFinal >= 5) {

                    echo '<div class="alert alert-success">';
                    echo "La persona aprueba.";
                    echo '</div>';
                } else {

                    echo '<div class="alert alert-danger">';
                    echo "La persona suspende.";
                    echo '</div>';
                }

                ?>

                <a href="index.php" class="btn btn-primary">
                    Volver al formulario
                </a>

            </div>

        </div>

    </div>

</body>

</html>