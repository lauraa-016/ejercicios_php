<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$texto = '';
$cifrado = null;
$descifrado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $_POST['texto'] ?? '';
    $desp = (int)($_POST['desplazamiento'] ?? 0);

    $cifrado = cifrarCesar($texto, $desp);
    $descifrado = $cifrado === -1 ? -1 : cifrarCesar($cifrado, $desp, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cesar</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <div>
            <label for="texto">Texto:</label>
            <input type="text" id="texto" name="texto" required>
        </div>
        <div>
            <label for="desplazamiento">Desplazamiento (1-25):</label>
            <input type="number" id="desplazamiento" name="desplazamiento" required>
        </div>
        <button type="submit">Cifrar</button>
    </form>

    <?php if ($cifrado !== null): ?>
        <?php if ($cifrado === -1): ?>
            <p>Error: el desplazamiento debe estar entre 1 y 25</p>
        <?php else: ?>
            <p>Cifrado: <?= htmlspecialchars($cifrado, ENT_QUOTES, 'UTF-8') ?></p>
            <p>Descifrado: <?= htmlspecialchars($descifrado, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
