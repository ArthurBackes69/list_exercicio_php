<?php

function calcularIMC($peso, $altura) {
    return $peso / ($altura * $altura);
}

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function gerarSenha($tamanho = 8) {
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#';
    return substr(str_shuffle(str_repeat($caracteres, $tamanho)), 0, $tamanho);
}

function contarVogais($texto) {
    return preg_match_all('/[aeiouáéíóúãõâêô]/iu', $texto);
}

function inverterTexto($texto) {
    return strrev($texto);
}

function calcularIdade($nascimento) {
    $data = new DateTime($nascimento);
    return $data->diff(new DateTime())->y;
}

function converterMoeda($valor, $cotacao) {
    return $valor * $cotacao;
}

function formatarTelefone($numero) {
    $numero = preg_replace('/\D/', '', $numero);

    if (strlen($numero) == 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $numero);
    }

    return $numero;
}

function gerarSaudacao() {
    $hora = date('H');

    if ($hora < 12) return "Bom dia";
    if ($hora < 18) return "Boa tarde";

    return "Boa noite";
}

function senhaForte($senha) {
    return strlen($senha) >= 8
        && preg_match('/[A-Z]/', $senha)
        && preg_match('/[a-z]/', $senha)
        && preg_match('/[0-9]/', $senha)
        && preg_match('/[^a-zA-Z0-9]/', $senha);
}

?>