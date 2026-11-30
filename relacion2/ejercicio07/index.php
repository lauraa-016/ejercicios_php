<?php

// Variables iniciales
$numero1 = "";
$numero2 = "";

$enviado = false;

// Comprobar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero1 = $_POST["numero1"];
    $numero2 = $_POST["numero2"];

    $enviado = true;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7 - Formulario</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white text-center">
                        <h3 class="mb-0">Formulario de números</h3>
                    </div>

                    <div class="card-body p-4">

                        <p class="text-secondary text-center">
                            Introduce dos números en el siguiente formulario.
                        </p>

                        <form action="" method="POST">

                            <div class="mb-3">

                                <label for="numero1" class="form-label">
                                    Primer número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero1"
                                    name="numero1"
                                    step="any"
                                    placeholder="Introduce el primer número"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label for="numero2" class="form-label">
                                    Segundo número
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="numero2"
                                    name="numero2"
                                    step="any"
                                    placeholder="Introduce el segundo número"
                                    required>

                            </div>

                            <div class="d-grid">

                                <button type="submit" class="btn btn-primary">
                                    Enviar números
                                </button>

                            </div>

                        </form>

                        <?php if ($enviado) { ?>

                            <div class="alert alert-success mt-4">

                                <h5>Datos recibidos correctamente</h5>

                                <p>
                                    Primer número:
                                    <strong><?php echo htmlspecialchars($numero1); ?></strong>
                                </p>

                                <p class="mb-0">
                                    Segundo número:
                                    <strong><?php echo htmlspecialchars($numero2); ?></strong>
                                </p>

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>