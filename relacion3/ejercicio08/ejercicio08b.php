<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8B - Texto</title>

    <script>
        function validarFormulario() {

            let opciones = document.getElementsByName("opcion");

            let seleccionada = false;

            for (let i = 0; i < opciones.length; i++) {

                if (opciones[i].checked) {
                    seleccionada = true;
                }
            }

            if (!seleccionada) {
                alert("Debes seleccionar una opción.");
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

        <input type="radio" name="opcion" value="mayusculas">

        <label>Mayúsculas</label>

        <br>

        <input type="radio" name="opcion" value="minusculas">

        <label>Minúsculas</label>

        <br><br>

        <button type="submit">Transformar</button>

    </form>

    <?php

    if (isset($_POST["texto"]) && isset($_POST["opcion"])) {

        $texto = $_POST["texto"];

        $opcion = $_POST["opcion"];

        if ($opcion == "mayusculas") {

            echo "<p>" . htmlspecialchars(mb_strtoupper($texto)) . "</p>";
        } elseif ($opcion == "minusculas") {

            echo "<p>" . htmlspecialchars(mb_strtolower($texto)) . "</p>";
        }
    }

    ?>

</body>

</html>