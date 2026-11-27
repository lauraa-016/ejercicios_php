<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6 - Dados</title>
</head>

<body>

    <h1>Simulación de dados</h1>

    <form method="POST">

        <label>Número de tiradas:</label>

        <input type="number" name="tiradas" min="1" required>

        <button type="submit">Simular</button>

    </form>

    <?php

    if (isset($_POST["tiradas"])) {

        $tiradas = (int) $_POST["tiradas"];

        if ($tiradas > 0) {

            // Inicializamos los contadores
            $dadoNormal = [0, 0, 0, 0, 0, 0];
            $dadoTrucado = [0, 0, 0, 0, 0, 0];

            for ($i = 0; $i < $tiradas; $i++) {

                // Lanzamiento del dado normal
                $resultadoNormal = random_int(1, 6);

                $dadoNormal[$resultadoNormal - 1]++;

                // Lanzamiento del dado trucado
                $resultadoTrucado = random_int(1, 8);

                if ($resultadoTrucado == 8 || $resultadoTrucado == 7 || $resultadoTrucado == 6) {
                    $resultadoTrucado = 6;
                }

                $dadoTrucado[$resultadoTrucado - 1]++;
            }

            echo "<h2>Resultados</h2>";

            echo "<table border='1' cellpadding='8'>";

            echo "<tr>
                    <th>Resultado</th>
                    <th>Dado normal</th>
                    <th>Dado trucado</th>
                  </tr>";

            for ($i = 0; $i < 6; $i++) {

                echo "<tr>";

                echo "<td>" . ($i + 1) . "</td>";

                echo "<td>" . $dadoNormal[$i] . "</td>";

                echo "<td>" . $dadoTrucado[$i] . "</td>";

                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Introduce un número de tiradas válido.";
        }
    }

    ?>

</body>

</html>