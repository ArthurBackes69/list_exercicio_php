<?php

function formatarTexto($texto) {
    return [
        "maiusculas" => mb_strtoupper($texto),
        "minusculas" => mb_strtolower($texto),
        "primeiraMaiuscula" => mb_convert_case($texto, MB_CASE_TITLE, "UTF-8"),
        "quantidadeCaracteres" => mb_strlen($texto)
    ];
}

// Exemplo de uso
$texto = "a empresa deseja padronizar automaticamente seus relatórios";

$resultado = formatarTexto($texto);

echo "Maiúsculas: " . $resultado["maiusculas"] . "<br>";
echo "Minúsculas: " . $resultado["minusculas"] . "<br>";
echo "Primeira letra de cada palavra: " . $resultado["primeiraMaiuscula"] . "<br>";
echo "Quantidade de caracteres: " . $resultado["quantidadeCaracteres"];

?>