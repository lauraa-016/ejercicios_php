<?php

// Variables iniciales
$resultado = "";
$error = "";
$numero1 = "";
$numero2 = "";
$operador = "";
$tipoFormulario = "";

// Comprobar si se ha enviado el formulario GET
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["numero1"])) {

    $numero1 = (int) $_GET["numero1"];
    $numero2 = (int) $_GET["numero2"];
    $operador = $_GET["operador"];

    $tipoFormulario = "GET";
}

// Comprobar si se ha enviado el formulario POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero1 = (int) $_POST["numero1"];
    $numero2 = (int) $_POST["numero2"];
    $operador = $_POST["operador"];

    $tipoFormulario = "POST";
}

// Realizar la operación si se ha enviado algún formulario
if ($tipoFormulario != "") {

    switch ($operador) {

        case "+":
            $resultado = $numero1 + $numero2;
            break;

        case "-":
            $resultado = $numero1 - $numero2;
            break;

        case "*":
            $resultado = $numero1 * $numero2;
            break;

        case "/":
            if ($numero2 != 0) {
                $resultado = $numero1 / $numero2;
            } else {
                $error = "No se puede dividir entre cero.";
            }
            break;

        case "%":
            if ($numero2 != 0) {
                $resultado = $numero1 % $numero2;
            } else {
                $error = "No se puede calcular el resto con divisor cero.";
            }
            break;

        default:
            $error = "Operador no válido.";
            break;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8 - Calculadora PHP</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <!-- Título -->
        <div class="text-center mb-5">

            <h1 class="display-5 fw-bold text-primary">
                Calculadora PHP
            </h1>

            <p class="lead text-secondary">
                Realiza operaciones matemáticas utilizando GET y POST.
            </p>

        </div>

        <div class="row g-4">

            <!-- FORMULARIO GET -->
            <div class="col-md-6">

                <div class="card shadow h-100">

                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Formulario GET</h3>
                    </div>

                    <div class="card-body">

                        <form action="" method="GET">

                            <div class="mb-3">

                                <label for="numero1Get" class="form-label">
                                    Primer número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero1Get"
                                    name="numero1"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label for="numero2Get" class="form-label">
                                    Segundo número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero2Get"
                                    name="numero2"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label for="operadorGet" class="form-label">
                                    Operador
                                </label>

                                <select
                                    class="form-select"
                                    id="operadorGet"
                                    name="operador"
                                    required>

                                    <option value="+">Suma (+)</option>
                                    <option value="-">Resta (-)</option>
                                    <option value="*">Multiplicación (*)</option>
                                    <option value="/">División (/)</option>
                                    <option value="%">Resto (%)</option>

                                </select>

                            </div>

                            <div class="d-grid">

                                <button type="submit" class="btn btn-primary">
                                    Calcular con GET
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            <!-- FORMULARIO POST -->
            <div class="col-md-6">

                <div class="card shadow h-100">

                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0">Formulario POST</h3>
                    </div>

                    <div class="card-body">

                        <form action="" method="POST">

                            <div class="mb-3">

                                <label for="numero1Post" class="form-label">
                                    Primer número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero1Post"
                                    name="numero1"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label for="numero2Post" class="form-label">
                                    Segundo número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero2Post"
                                    name="numero2"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label for="operadorPost" class="form-label">
                                    Operador
                                </label>

                                <select
                                    class="form-select"
                                    id="operadorPost"
                                    name="operador"
                                    required>

                                    <option value="+">Suma (+)</option>
                                    <option value="-">Resta (-)</option>
                                    <option value="*">Multiplicación (*)</option>
                                    <option value="/">División (/)</option>
                                    <option value="%">Resto (%)</option>

                                </select>

                            </div>

                            <div class="d-grid">

                                <button type="submit" class="btn btn-success">
                                    Calcular con POST
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <!-- MOSTRAR RESULTADO -->
        <?php if ($tipoFormulario != "") { ?>

            <div class="card shadow mt-5">

                <div class="card-body text-center">

                    <h3 class="text-primary mb-3">
                        Resultado <?php echo $tipoFormulario; ?>
                    </h3>

                    <?php if ($error != "") { ?>

                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>

                    <?php } else { ?>

                        <div class="alert alert-success">

                            <h4 class="mb-0">
                                <?php
                                echo $numero1 . " " . $operador . " " . $numero2;
                                echo " = " . $resultado;
                                ?>
                            </h4>

                        </div>

                    <?php } ?>

                </div>

            </div>

        <?php } ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>