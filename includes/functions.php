<?php

function gerarProtocoloUnico() {
    return strtoupper(uniqid('PROTO-'));
}

function limparTexto($texto) {
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validarTelefone($telefone) {
    // Remove caracteres especiais e verifica se tem 10 ou 11 dígitos
    $numero = preg_replace('/[^0-9]/', '', $telefone);
    return strlen($numero) >= 10 && strlen($numero) <= 11;
}

function formatarTelefone($telefone) {
    $numero = preg_replace('/[^0-9]/', '', $telefone);
    if (strlen($numero) == 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $numero);
    } elseif (strlen($numero) == 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $numero);
    }
    return $telefone;
}
