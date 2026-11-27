<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9 - Palabra más larga</title>
</head>

<body>

    <h1>Buscar la palabra más larga</h1>

    <form method="POST">

        <label>Introduce un texto:</label>

        <input type="text" name="texto" required>

        <button type="submit">Buscar</button>

    </form>

    <?php

    if (isset($_POST["texto"])) {

        $texto = trim($_POST["texto"]);

        // Separamos el texto en palabras
        $palabras = preg_split("/\s+/", $texto);

        $palabraMasLarga = "";

        foreach ($palabras as $palabra) {

            if (mb_strlen($palabra) > mb_strlen($palabraMasLarga)) {

                $palabraMasLarga = $palabra;
            }
        }

        echo "<h2>Resultado</h2>";

        echo "La palabra más larga es: "
            . htmlspecialchars($palabraMasLarga);
    }

    ?>

</body>

</html>