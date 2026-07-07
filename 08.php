<?php

function ordenarNomes($nomes)
{
    $lista = explode(",", $nomes);
    $lista = array_map("trim", $lista);
    sort($lista);

    return $lista;
}

$resultado = ordenarNomes("Carlos, Ana, João, Maria, Pedro");

echo "<pre>";
print_r($resultado);
echo "</pre>";

?>