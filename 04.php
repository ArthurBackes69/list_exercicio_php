<?php

function gerarSenha($quantidade)
{
    $caracteres = "1234567890qwertyuiopasdfghjklçzxcvbnm!@#$%¨&*()=-[]~/;.,{}^:><?'";
    $senha = "";

    $tamanho = strlen($caracteres);

    for ($i = 0; $i < $quantidade; $i++) {
        $indice = random_int(0, $tamanho - 1);
        $senha .= $caracteres[$indice];
    }

    return $senha;
}
echo "Senha gerada: " . gerarSenha(12);

?>