<?php

function analisarTexto($texto)
{
    $palavras = str_word_count($texto, 0, "áàãâäéèêëíìîïóòõôöúùûüçÁÀÃÂÄÉÈÊËÍÌÎÏÓÒÕÔÖÚÙÛÜÇ");
    $caracteres = strlen($texto);

    preg_match_all('/[aeiouáàãâäéèêëíìîïóòõôöúùûü]/iu', $texto, $vogais);
    preg_match_all('/[bcdfghjklmnpqrstvwxyzç]/iu', $texto, $consoantes);

    return [
        "palavras" => $palavras,
        "caracteres" => $caracteres,
        "vogais" => count($vogais[0]),
        "consoantes" => count($consoantes[0])
    ];
}

$texto = "exemplo de texto:";

$resultado = analisarTexto($texto);

echo "Palavras: " . $resultado["palavras"] . "<br>";
echo "Caracteres: " . $resultado["caracteres"] . "<br>";
echo "Vogais: " . $resultado["vogais"] . "<br>";
echo "Consoantes: " . $resultado["consoantes"];

?>