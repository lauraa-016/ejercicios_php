<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ejercicio 18 - Generador de menús</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4">Generador de menús</h1>

        <form method="POST" class="mb-4">

            <div class="mb-3">

                <label class="form-label">Número de menús que quieres generar:</label>

                <input type="number" name="cantidad" class="form-control" min="1" max="20" required>

            </div>

            <button type="submit" class="btn btn-primary">
                Generar menús
            </button>

        </form>

        <?php

        // Array con los platos disponibles
        $menu = [
            'entrante' => array(
                'Ensalada César',
                'Hummus',
                'Boquerones al natural'
            ),

            'primero' => array(
                'Gazpachuelo',
                'Salmorejo',
                'Ajo Blanco'
            ),

            'segundo' => array(
                'Fritura Malagueña',
                'Conejo al ajillo',
                'Pisto con huevo'
            ),

            'postre' => array(
                'Helado 3 sabores',
                'Flan',
                'Tarta de Queso'
            )
        ];


        if (isset($_POST["cantidad"])) {

            $cantidad = (int) $_POST["cantidad"];

            if ($cantidad >= 1 && $cantidad <= 20) {

                echo "<h2 class='mb-4'>Menús sugeridos</h2>";

                // Generamos tantos menús como haya solicitado el usuario
                for ($i = 1; $i <= $cantidad; $i++) {

                    // Elegimos un plato aleatorio de cada categoría
                    $entrante = $menu["entrante"][array_rand($menu["entrante"])];

                    $primero = $menu["primero"][array_rand($menu["primero"])];

                    $segundo = $menu["segundo"][array_rand($menu["segundo"])];

                    $postre = $menu["postre"][array_rand($menu["postre"])];

        ?>

                    <div class="card shadow-sm mb-4">

                        <div class="card-header bg-primary text-white">

                            <h4 class="mb-0">
                                Menú <?php echo $i; ?>
                            </h4>

                        </div>

                        <div class="card-body">

                            <p>
                                <strong>Entrante:</strong>
                                <?php echo htmlspecialchars($entrante); ?>
                            </p>

                            <p>
                                <strong>Primer plato:</strong>
                                <?php echo htmlspecialchars($primero); ?>
                            </p>

                            <p>
                                <strong>Segundo plato:</strong>
                                <?php echo htmlspecialchars($segundo); ?>
                            </p>

                            <p>
                                <strong>Postre:</strong>
                                <?php echo htmlspecialchars($postre); ?>
                            </p>

                        </div>

                    </div>

        <?php
                }
            } else {

                echo "<div class='alert alert-danger'>";
                echo "Introduce una cantidad entre 1 y 20.";
                echo "</div>";
            }
        }

        ?>

    </div>

</body>

</html>