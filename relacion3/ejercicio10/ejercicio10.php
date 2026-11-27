<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10 - Orden inverso</title>
</head>

<body>

    <h1>Invertir el orden de las palabras</h1>

    <form method="POST">

        <label>Introduce un texto:</label>

        <input type="text" name="texto" required>

        <button type="submit">Invertir</button>

    </form>

    <?php

    if (isset($_POST["texto"])) {

        $texto = trim($_POST["texto"]);

        // Separamos las palabras
        $palabras = preg_split("/\s+/", $texto);

        // Invertimos el array
        $palabrasInvertidas = array_reverse($palabras);

        // Unimos de nuevo las palabras
        $resultado = implode(" ", $palabrasInvertidas);

        echo "<h2>Resultado</h2>";

        echo htmlspecialchars($resultado);
    }

    ?>

</body>

</html>