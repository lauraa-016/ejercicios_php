<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6 - Listado de personas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="text-center mb-4">
            <h1 class="text-primary">Listado de personas</h1>
            <p class="text-secondary">
                Ejemplo de tabla generada mediante PHP
            </p>
        </div>

        <?php

        // Array con los datos de las personas
        $personas = array(
            array(
                "nombre" => "Laura",
                "apellido" => "García",
                "correo" => "laura@gmail.com",
                "telefono" => "600123456",
                "edad" => 20
            ),

            array(
                "nombre" => "Marcos",
                "apellido" => "López",
                "correo" => "marcos@gmail.com",
                "telefono" => "611234567",
                "edad" => 25
            ),

            array(
                "nombre" => "Ana",
                "apellido" => "Martínez",
                "correo" => "ana@gmail.com",
                "telefono" => "622345678",
                "edad" => 22
            ),

            array(
                "nombre" => "Carlos",
                "apellido" => "Sánchez",
                "correo" => "carlos@gmail.com",
                "telefono" => "633456789",
                "edad" => 30
            ),

            array(
                "nombre" => "Lucía",
                "apellido" => "Fernández",
                "correo" => "lucia@gmail.com",
                "telefono" => "644567890",
                "edad" => 21
            ),

            array(
                "nombre" => "Daniel",
                "apellido" => "Rodríguez",
                "correo" => "daniel@gmail.com",
                "telefono" => "655678901",
                "edad" => 27
            )
        );

        ?>

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Directorio de contactos</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover table-bordered align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Correo electrónico</th>
                                <th>Teléfono</th>
                                <th>Edad</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($personas as $persona) { ?>

                                <tr>
                                    <td><?php echo $persona["nombre"]; ?></td>
                                    <td><?php echo $persona["apellido"]; ?></td>
                                    <td><?php echo $persona["correo"]; ?></td>
                                    <td><?php echo $persona["telefono"]; ?></td>
                                    <td><?php echo $persona["edad"]; ?> años</td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    <span class="badge bg-primary">
                        Total de personas: <?php echo count($personas); ?>
                    </span>
                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>