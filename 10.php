<?php

function calcularMedia($notas) {
    $soma = 0;
    $maior = $notas[0];
    $menor = $notas[0];

    for ($i = 0; $i < count($notas); $i++) {
        $soma += $notas[$i];

        if ($notas[$i] > $maior) {
            $maior = $notas[$i];
        }

        if ($notas[$i] < $menor) {
            $menor = $notas[$i];
        }
    }

    $media = $soma / count($notas);

    if ($media >= 7) {
        $situacao = "Aprovado";
    } elseif ($media >= 5) {
        $situacao = "Recuperação";
    } else {
        $situacao = "Reprovado";
    }

    return [
        "maiorNota" => $maior,
        "menorNota" => $menor,
        "media" => number_format($media, 2),
        "situacao" => $situacao
    ];
}

// Exemplo de uso
$notas = [6, 8, 7, 5, 9];

$resultado = calcularMedia($notas);

echo "Maior nota: " . $resultado["maiorNota"] . "<br>";
echo "Menor nota: " . $resultado["menorNota"] . "<br>";
echo "Média: " . $resultado["media"] . "<br>";
echo "Situação: " . $resultado["situacao"];

?>