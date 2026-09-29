<?php

function criptografarMensagem($texto) {
    return str_rot13($texto);
}

function descriptografarMensagem($texto) {
    return str_rot13($texto);
}

$mensagem = $_POST['mensagem'] ?? '';
$criptografada = '';
$descriptografada = '';

if ($mensagem != '') {
    $criptografada = criptografarMensagem($mensagem);
    $descriptografada = descriptografarMensagem($criptografada);
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cifra de César</title>
</head>
<body>

<h2>Criptografia Simples</h2>

<form method="POST">
    <label>Digite uma mensagem:</label><br>
    <input type="text" name="mensagem" required>
    <button type="submit">Criptografar</button>
</form>

<?php if ($mensagem != ''): ?>

    <h3>Mensagem criptografada:</h3>
    <?= htmlspecialchars($criptografada) ?>

    <h3>Mensagem descriptografada:</h3>
    <?= htmlspecialchars($descriptografada) ?>

<?php endif; ?>

</body>
</html>