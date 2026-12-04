<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$texto = '';
$caracter = '';
$resultados = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Se calcula con el valor original; el escapado se aplica solo al mostrar
    $texto = $_POST['texto'] ?? '';
    $caracter = $_POST['caracter'] ?? '';

    $resultados = [
        'Case-insensitive' => contarCaracter($texto, $caracter, false),
        'Case-sensitive'   => contarCaracter($texto, $caracter),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contar caracter</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <h3>Introduce un texto y un caracter</h3>
        <div>
            <label for="texto">Texto:</label>
            <input type="text" id="texto" name="texto" required>
        </div>
        <div>
            <label for="caracter">Caracter:</label>
            <input type="text" id="caracter" name="caracter" required>
        </div>
        <div>
            <button type="submit">Enviar</button>
        </div>
    </form>

    <?php if ($resultados !== null): ?>
        <h4>
            Resultado para "<?= htmlspecialchars($caracter, ENT_QUOTES, 'UTF-8') ?>"
            en "<?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?>"
        </h4>
        <?php foreach ($resultados as $modo => $valor): ?>
            <p>
                <?= $modo ?>:
                <?= $valor === -1 ? 'Error: el caracter debe tener longitud 1' : $valor ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
