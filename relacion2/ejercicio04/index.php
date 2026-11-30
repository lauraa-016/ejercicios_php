<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 - Días de la semana</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">Array constante de días de la semana</h2>
            </div>

            <div class="card-body">

                <?php

                // Array constante de días de la semana
                const DIAS_SEMANA = array(
                    "Lunes",
                    "Martes",
                    "Miercoles",
                    "Jueves",
                    "Viernes",
                    "Sabado",
                    "Domingo"
                );

                // Mostrar un solo día
                echo "<div class='alert alert-info'>";
                echo "Hoy es: <strong>" . DIAS_SEMANA[4] . "</strong>";
                echo "</div>";

                // Mostrar todos los días
                echo "<h4 class='mt-4'>Días de la semana</h4>";

                for ($i = 0; $i < 7; $i++) {
                    echo "<p class='border-bottom pb-2'>";
                    echo "Día " . ($i + 1) . ": " . DIAS_SEMANA[$i];
                    echo "</p>";
                }

                echo "<hr>";

                // Lista numerada con Bootstrap
                echo "<h4>Lista numerada</h4>";

                echo "<ol class='list-group list-group-numbered mb-4'>";

                for ($i = 0; $i < 7; $i++) {
                    echo "<li class='list-group-item'>";
                    echo DIAS_SEMANA[$i];
                    echo "</li>";
                }

                echo "</ol>";

                // Mostrar la longitud del array
                echo "<p class='mt-3'>";
                echo "Los días de la semana son: ";
                echo "<span class='badge bg-primary'>";
                echo count(DIAS_SEMANA);
                echo "</span>";
                echo "</p>";

                ?>

                <hr>

                <!-- Componentes Bootstrap de prueba -->

                <h5>Otros componentes Bootstrap</h5>

                <button class="btn btn-success">
                    Botón de ejemplo
                </button>

                <button class="btn btn-outline-primary">
                    Otro botón
                </button>

                <div class="mt-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <span class="ms-2">Ejemplo de spinner</span>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>