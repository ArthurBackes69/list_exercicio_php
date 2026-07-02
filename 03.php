<?php
function mascararCpf($cpf) {

    $cpf = preg_replace('/\D/', '', $cpf);

   
    if (strlen($cpf) != 11) {
        return "CPF inválido";
    }

    
    return str_repeat("*", 7) . substr($cpf, -4);
}


$cpf = "14826681923";
echo mascararCpf($cpf); 
?>