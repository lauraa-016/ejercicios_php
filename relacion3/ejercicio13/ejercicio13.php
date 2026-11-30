<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 13 - Strings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1>Funciones de cadenas de texto</h1>

        <form method="POST" class="mb-4">

            <label class="form-label">Introduce una cadena de texto:</label>

            <input type="text" name="texto" class="form-control" required>

            <button type="submit" class="btn btn-primary mt-3">
                Analizar texto
            </button>

        </form>

        <?php

        if (isset($_POST["texto"])) {

            $texto = trim($_POST["texto"]);

            // Invertir todos los caracteres
            $reves = strrev($texto);
            $esPalindromo = strcasecmp(strtolower($texto), strtolower($reves)) === 0 ? "Si" : "No";

            $palabras = explode(" ", $texto);

            $palabrasReves = implode(" ", array_reverse($palabras));


            // Convertir a mayúsculas y minúsculas
            $mayusculas = mb_strtoupper($texto); // mb_ tildes, ñ, caracteres especiales

            $minusculas = mb_strtolower($texto);

            // Contar caracteres y palabras
            $numeroCaracteres = mb_strlen($texto);

            $numeroPalabras = count($palabras);

            // Aplicar funciones hash
            $resultadoCrypt = crypt($texto, "salt");

            $resultadoMd5 = md5($texto);

            $resultadoSha1 = sha1($texto);

        ?>

            <div class="alert alert-primary">
                <h5>Texto del revés</h5>
                <?php echo htmlspecialchars($reves); ?>

                <br>

                <?php

                if ($esPalindromo) {
                    echo "Es un palíndromo.";
                } else {
                    echo "No es un palíndromo.";
                }

                ?>
            </div>

            <div class="alert alert-secondary">
                <h5>Palabras en orden inverso</h5>
                <?php echo htmlspecialchars($palabrasReves); ?>
            </div>

            <div class="alert alert-success">
                <h5>Mayúsculas</h5>
                <?php echo htmlspecialchars($mayusculas); ?>
            </div>

            <div class="alert alert-info">
                <h5>Minúsculas</h5>
                <?php echo htmlspecialchars($minusculas); ?>
            </div>

            <div class="alert alert-warning">
                <h5>Recuento</h5>

                Número de caracteres: <?php echo $numeroCaracteres; ?>

                <br>

                Número de palabras: <?php echo $numeroPalabras; ?>
            </div>

            <div class="alert alert-danger">
                <h5>Funciones de cifrado y hash</h5>

                <strong>crypt:</strong>
                <?php echo htmlspecialchars($resultadoCrypt); ?>

                <br>

                <strong>md5:</strong>
                <?php echo $resultadoMd5; ?>

                <br>

                <strong>sha1:</strong>
                <?php echo $resultadoSha1; ?>

            </div>

        <?php
        }

        ?>

    </div>

</body>

</html>