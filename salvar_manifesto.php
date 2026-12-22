<?php
require_once 'seguranca.php';
require_once 'conexao.php';

// Só quem está logado pode registrar
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: manifesto.php');
    exit;
}
exigir_csrf();

$nome      = campo('nome');
$email     = campo('email');
$telefone  = campo('telefone', 20) ?: null;
$tipo      = campo('tipo');
$titulo    = campo('titulo');
$descricao = campo('descricao', 5000);
$tipos     = ['reclamacao', 'denuncia', 'elogio', 'sugestao', 'solicitacao'];

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($tipo, $tipos, true) || $titulo === '' || $descricao === '') {
    echo "<script>alert('Preencha os campos obrigatórios.'); window.history.back();</script>";
    exit;
}

$id_usuario = (int)$_SESSION['user'];
$assunto = "[$tipo] $titulo";
$stmt = mysqli_prepare($conexao, 'INSERT INTO reclamacoes (id_usuario, nome, email, telefone, assunto, mensagem) VALUES (?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'isssss', $id_usuario, $nome, $email, $telefone, $assunto, $descricao);
mysqli_stmt_execute($stmt);
$protocolo = (int)mysqli_insert_id($conexao);

echo "<script>alert('Manifestação enviada com sucesso! Seu protocolo é: $protocolo'); window.location.href = 'paginicial.php';</script>";
