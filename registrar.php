<?php
require_once 'seguranca.php';
require_once 'conexao.php';

function voltar($mensagem) {
    echo "<script>alert('$mensagem'); window.history.back();</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?mode=cadastro');
    exit;
}
exigir_csrf();

$nome  = campo('nome');
$email = campo('email');
$senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) {
    voltar('Preencha nome, e-mail válido e senha com 8 caracteres ou mais.');
}

$stmt = mysqli_prepare($conexao, 'SELECT id FROM usuarios WHERE email = ?');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
if (mysqli_fetch_row(mysqli_stmt_get_result($stmt))) {
    voltar('Este e-mail já está cadastrado!');
}

$hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conexao, 'INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sss', $nome, $email, $hash);
mysqli_stmt_execute($stmt);

echo "<script>alert('Cadastro realizado com sucesso! Faça login.'); window.location.href = 'index.php';</script>";
