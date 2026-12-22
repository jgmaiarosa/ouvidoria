<?php
$config = require __DIR__ . (file_exists(__DIR__ . '/config.php') ? '/config.php' : '/config.exemplo.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Erros vão para o log do servidor; o visitante vê só uma mensagem simples
set_exception_handler(function ($e) {
    error_log($e);
    http_response_code(500);
    exit('Erro no servidor. Tente novamente.');
});

$conexao = mysqli_connect($config['db_servidor'], $config['db_usuario'], $config['db_senha']);
$banco = preg_replace('/\W/', '', $config['db_nome']);
mysqli_query($conexao, "CREATE DATABASE IF NOT EXISTS `$banco` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conexao, $banco);
mysqli_set_charset($conexao, 'utf8mb4');

mysqli_query($conexao, "CREATE TABLE IF NOT EXISTS usuarios (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nome           VARCHAR(150) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    senha          VARCHAR(255) NOT NULL,
    tipo           ENUM('usuario','admin') DEFAULT 'usuario',
    data_cadastro  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

mysqli_query($conexao, "CREATE TABLE IF NOT EXISTS reclamacoes (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario     INT NULL,
    nome           VARCHAR(150) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    telefone       VARCHAR(20) NULL,
    assunto        VARCHAR(170) NOT NULL,
    mensagem       TEXT NOT NULL,
    status         VARCHAR(20) DEFAULT 'Aberta',
    data_envio     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resposta       TEXT NULL,
    data_resposta  TIMESTAMP NULL,
    CONSTRAINT fk_reclamacoes_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
        ON DELETE SET NULL
) ENGINE=InnoDB");

// Cria o administrador só se o config.php definir e-mail e senha
if ($config['admin_email'] !== '' && strlen($config['admin_senha']) >= 8) {
    $hash = password_hash($config['admin_senha'], PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conexao, "INSERT IGNORE INTO usuarios (nome, email, senha, tipo) VALUES ('Admin', ?, ?, 'admin')");
    mysqli_stmt_bind_param($stmt, 'ss', $config['admin_email'], $hash);
    mysqli_stmt_execute($stmt);
}
