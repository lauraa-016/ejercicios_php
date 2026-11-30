<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5 - Array asociativo</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">Temperaturas máximas de la semana</h2>
            </div>

            <div class="card-body">

                <?php

                // Array asociativo constante de días y temperaturas
                const DIAS_SEMANA = array(
                    "Lunes" => 31,
                    "Martes" => 32,
                    "Miercoles" => 30,
                    "Jueves" => 31,
                    "Viernes" => 29,
                    "Sabado" => 30,
                    "Domingo" => 31
                );

                // Mostrar la temperatura del viernes
                echo "<div class='alert alert-info'>";
                echo "La temperatura máxima del viernes es: ";
                echo "<strong>" . DIAS_SEMANA["Viernes"] . "ºC</strong>";
                echo "</div>";

                ?>

                <!-- Recorrido con foreach -->
                <h4 class="mt-4">Temperaturas por día</h4>

                <?php

                foreach (DIAS_SEMANA as $dia => $temp) {
                    echo "<p class='border-bottom pb-2'>";
                    echo "La temperatura máxima del " . $dia . " es: ";
                    echo "<strong>" . $temp . "ºC</strong>";
                    echo "</p>";
                }

                ?>

                <hr>

                <!-- Lista numerada -->
                <h4>Lista numerada de temperaturas</h4>

                <ol class="list-group list-group-numbered mb-4">

                    <?php

                    foreach (DIAS_SEMANA as $dia => $temp) {
                        echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                        echo "Temperatura máxima del " . $dia;

                        echo "<span class='badge bg-primary rounded-pill'>";
                        echo $temp . "ºC";
                        echo "</span>";

                        echo "</li>";
                    }

                    ?>

                </ol>

                <hr>

                <!-- Tabla Bootstrap -->
                <h4>Tabla de temperaturas</h4>

                <div class="table-responsive">

                    <table class="table table-striped table-hover table-bordered text-center align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Día</th>
                                <th>Temperatura máxima</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            foreach (DIAS_SEMANA as $dia => $temp) {
                                echo "<tr>";
                                echo "<td>" . $dia . "</td>";
                                echo "<td>" . $temp . "ºC</td>";
                                echo "</tr>";
                            }

                            ?>

                        </tbody>

                    </table>

                </div>

                <div class="alert alert-success">
                    Total de días registrados:
                    <strong><?php echo count(DIAS_SEMANA); ?></strong>
                </div>

                <hr>

                <!-- Componentes Bootstrap de prueba -->
                <h5>Otros componentes Bootstrap</h5>

                <button class="btn btn-primary">
                    Botón de ejemplo
                </button>

                <button class="btn btn-outline-success">
                    Otro botón
                </button>

                <div class="mt-4">
                    <div class="spinner-grow text-success" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <span class="ms-2">Ejemplo de spinner-grow</span>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>