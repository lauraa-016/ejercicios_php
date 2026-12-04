<?php
require_once __DIR__ . '/../lib/libreria_examen.php';

$a = '';
$b = '';
$resultados = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Se calcula con el valor original; el escapado se aplica solo al mostrar
    $a = trim($_POST['cadena1'] ?? '');
    $b = trim($_POST['cadena2'] ?? '');

    $resultados = [
        'Sin ignorar espacios' => esAnagrama($a, $b, false),
        'Ignorando espacios'   => esAnagrama($a, $b),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Anagramas</title>
</head>
<body>
    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <h3>Introduce dos cadenas y te digo si son anagramas</h3>
        <div>
            <label for="cadena1">Cadena 1:</label>
            <input type="text" id="cadena1" name="cadena1" required>
        </div>
        <div>
            <label for="cadena2">Cadena 2:</label>
            <input type="text" id="cadena2" name="cadena2" required>
        </div>
        <div>
            <button type="submit">Enviar</button>
        </div>
    </form>

    <?php if ($resultados !== null): ?>
        <h4>
            "<?= htmlspecialchars($a, ENT_QUOTES, 'UTF-8') ?>" y
            "<?= htmlspecialchars($b, ENT_QUOTES, 'UTF-8') ?>"
        </h4>
        <?php foreach ($resultados as $modo => $valor): ?>
            <p>
                <?= $modo ?>:
                <?php
                if ($valor === -1) {
                    echo 'Error: alguna cadena esta vacia';
                } elseif ($valor === 1) {
                    echo 'Son anagramas';
                } else {
                    echo 'No son anagramas';
                }
                ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
