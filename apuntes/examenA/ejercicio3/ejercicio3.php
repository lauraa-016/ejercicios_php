<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$dni = '';
$resultados = null;

function mensaje(int $valor, string $dni): string
{
    if ($valor === -1) {
        return 'Error: formato incorrecto';
    }
    if ($valor === 1) {
        return 'DNI valido';
    }
    $letraOk = letraDNI((int)substr($dni, 0, 8));
    return 'Letra incorrecta (deberia ser ' . $letraOk . ')';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $resultados = [
        'Admitiendo minusculas'  => validarDNI($dni, true),
        'Sin admitir minusculas' => validarDNI($dni),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>DNI</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <label for="dni">DNI:</label>
        <input type="text" id="dni" name="dni" required>
        <button type="submit">Validar</button>
    </form>

    <?php if ($resultados !== null): ?>
        <h4>DNI: <?= htmlspecialchars($dni, ENT_QUOTES, 'UTF-8') ?></h4>
        <?php foreach ($resultados as $modo => $valor): ?>
            <p>
                <?= $modo ?>:
                <?= htmlspecialchars(mensaje($valor, $dni), ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
