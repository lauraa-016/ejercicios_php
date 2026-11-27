<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8A - Texto</title>

    <script>
        function validarFormulario() {

            let mayusculas = document.getElementById("mayusculas").checked;
            let minusculas = document.getElementById("minusculas").checked;

            if (!mayusculas && !minusculas) {
                alert("Debes seleccionar al menos una opción.");
                return false;
            }

            return true;
        }
    </script>
</head>

<body>

    <h1>Transformar texto</h1>

    <form method="POST" onsubmit="return validarFormulario()">

        <label>Introduce un texto:</label>

        <input type="text" name="texto" required>

        <br><br>

        <input type="checkbox" id="mayusculas" name="mayusculas" value="1">

        <label for="mayusculas">Mayúsculas</label>

        <br>

        <input type="checkbox" id="minusculas" name="minusculas" value="1">

        <label for="minusculas">Minúsculas</label>

        <br><br>

        <button type="submit">Transformar</button>

    </form>

    <?php

    if (isset($_POST["texto"])) {

        $texto = $_POST["texto"];

        if (isset($_POST["mayusculas"])) {

            echo "<p>Mayúsculas: " . htmlspecialchars(mb_strtoupper($texto)) . "</p>";
        }

        if (isset($_POST["minusculas"])) {

            echo "<p>Minúsculas: " . htmlspecialchars(mb_strtolower($texto)) . "</p>";
        }
    }

    ?>

</body>

</html>