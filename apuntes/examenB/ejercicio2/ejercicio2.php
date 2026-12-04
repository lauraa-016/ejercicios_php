<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$texto = '';
$resultados = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $_POST['texto'] ?? '';
    $resultados = [
        'Palabras de 4 o mas letras' => contarPalabras($texto, 4),
        'Todas las palabras'         => contarPalabras($texto),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Palabras</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <label for="texto">Texto:</label>
        <input type="text" id="texto" name="texto" required>
        <button type="submit">Contar</button>
    </form>

    <?php if ($resultados !== null): ?>
        <h4>Texto: <?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></h4>
        <?php foreach ($resultados as $modo => $valor): ?>
            <p>
                <?= $modo ?>:
                <?= $valor === -1 ? 'Error: texto vacio' : $valor ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
