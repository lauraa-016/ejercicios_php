<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$lista = '';
$resultados = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lista = trim($_POST['lista'] ?? '');
    $resultados = [
        'Sin decimales' => mediaNumeros($lista, 0),
        'Dos decimales' => mediaNumeros($lista),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Media</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <label for="lista">Numeros separados por comas:</label>
        <input type="text" id="lista" name="lista" required>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($resultados !== null): ?>
        <h4>Lista: <?= htmlspecialchars($lista, ENT_QUOTES, 'UTF-8') ?></h4>
        <?php foreach ($resultados as $modo => $valor): ?>
            <p>
                <?= $modo ?>:
                <?= $valor === -1.0 ? 'Error: lista no valida' : $valor ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
