<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificación final</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        function validarFormulario() {

            let correo = document.getElementById("correo").value;
            let tipoDocumento = document.getElementById("tipoDocumento").value;
            let documento = document.getElementById("documento").value.toUpperCase();
            let soporte = document.getElementById("soporte").value.toUpperCase();

            // Comprobar el correo electrónico
            let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!expresionCorreo.test(correo)) {
                alert("El correo electrónico no es válido.");
                return false;
            }

            // Comprobar DNI
            if (tipoDocumento == "dni") {

                let expresionDNI = /^[0-9]{8}[A-Z]$/;

                if (!expresionDNI.test(documento)) {
                    alert("El DNI no tiene un formato válido.");
                    return false;
                }
            }

            // Comprobar NIE
            if (tipoDocumento == "nie" || tipoDocumento == "tie") {

                let expresionNIE = /^[XYZ][0-9]{7}[A-Z]$/;

                if (!expresionNIE.test(documento)) {
                    alert("El NIE no tiene un formato válido.");
                    return false;
                }
            }

            // Comprobar número de soporte del TIE
            if (tipoDocumento == "tie") {

                let expresionSoporte = /^E[0-9]{8}$/;

                if (!expresionSoporte.test(soporte)) {
                    alert("El número de soporte debe empezar por E y tener 8 dígitos.");
                    return false;
                }
            }

            return true;
        }

        // Mostrar el campo de soporte solamente para TIE
        function mostrarSoporte() {

            let tipo = document.getElementById("tipoDocumento").value;

            let campo = document.getElementById("campoSoporte");

            if (tipo == "tie") {
                campo.style.display = "block";
            } else {
                campo.style.display = "none";
            }
        }
    </script>
</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1 class="mb-4">Cálculo de calificación</h1>

        <form action="calcular.php" method="POST" onsubmit="return validarFormulario()">

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" id="correo" name="correo" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de documento</label>

                <select class="form-select" name="tipoDocumento" id="tipoDocumento"
                    onchange="mostrarSoporte()" required>

                    <option value="">Selecciona un documento</option>
                    <option value="dni">DNI</option>
                    <option value="nie">NIE</option>
                    <option value="tie">TIE</option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Número de documento</label>
                <input type="text" class="form-control" id="documento" name="documento" required>
            </div>

            <div class="mb-3" id="campoSoporte" style="display:none;">

                <label class="form-label">Número de soporte del TIE</label>

                <input type="text" class="form-control" id="soporte" name="soporte">

            </div>

            <div class="mb-3">
                <label class="form-label">Nota inicial (10 %)</label>
                <input type="number" class="form-control" name="inicial" min="0" max="10" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Primera nota (20 %)</label>
                <input type="number" class="form-control" name="primera" min="0" max="10" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Segunda nota (30 %)</label>
                <input type="number" class="form-control" name="segunda" min="0" max="10" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tercera nota (40 %)</label>
                <input type="number" class="form-control" name="tercera" min="0" max="10" step="0.01" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Calcular calificación
            </button>

        </form>

    </div>

</body>

</html>