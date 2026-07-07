<?php

function calcularDesconto($valor)
{
    if ($valor > 1000) {
        $percentual = 30;
    } elseif ($valor > 500) {
        $percentual = 20;
    } elseif ($valor > 100) {
        $percentual = 10;
    } else {
        $percentual = 0;
    }

    $desconto = $valor * ($percentual / 100);
    $valorFinal = $valor - $desconto;

    return [
        "valorOriginal" => $valor,
        "desconto" => $desconto,
        "valorFinal" => $valorFinal
    ];
}

$resultado = calcularDesconto(1200);

echo "Valor original: R$ " . number_format($resultado["valorOriginal"], 2, ",", ".") . "<br>";
echo "Desconto: R$ " . number_format($resultado["desconto"], 2, ",", ".") . "<br>";
echo "Valor final: R$ " . number_format($resultado["valorFinal"], 2, ",", ".");

?>