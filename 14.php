<?php

function estatisticasNumericas($numeros) {
    sort($numeros);

    $qtd = count($numeros);
    $soma = array_sum($numeros);

    $mediana = ($qtd % 2 == 0)
        ? ($numeros[$qtd / 2 - 1] + $numeros[$qtd / 2]) / 2
        : $numeros[floor($qtd / 2)];

    $pares = 0;
    $impares = 0;

    foreach ($numeros as $n) {
        if ($n % 2 == 0) {
            $pares++;
        } else {
            $impares++;
        }
    }

    return [
        "Soma" => $soma,
        "Média" => $soma / $qtd,
        "Maior valor" => max($numeros),
        "Menor valor" => min($numeros),
        "Mediana" => $mediana,
        "Pares" => $pares,
        "Ímpares" => $impares
    ];
}

$resultado = null;

if (isset($_POST['numeros'])) {
    $numeros = array_map('floatval', explode(',', $_POST['numeros']));

    if (count($numeros) > 0) {
        $resultado = estatisticasNumericas($numeros);
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Estatísticas Numéricas</title>
</head>
<body>

<h2>Estatísticas Numéricas</h2>

<form method="POST">
    <label>Digite os números separados por vírgula:</label><br>
    <input type="text" name="numeros" placeholder="10, 20, 30, 40" required>
    <button type="submit">Calcular</button>
</form>

<?php if ($resultado !== null): ?>

    <h3>Resultados:</h3>

    <?php foreach ($resultado as $chave => $valor): ?>
        <p>
            <strong><?= $chave ?>:</strong>
            <?= $valor ?>
        </p>
    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>