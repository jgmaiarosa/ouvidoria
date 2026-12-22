<?php
require_once 'seguranca.php';

if (!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}
// Primeiro nome e tipo do usuário para o topo
$primeiroNome = $_SESSION['primeiro_nome'] ?? explode(' ', $_SESSION['nome'])[0];
$tipoUsuario  = $_SESSION['tipo'] ?? 'usuario';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ouvidoria Online - Manifestações</title>
    <link rel="stylesheet" href="manifesto.css">
</head>
<body>
    <header>
        <div class="topo">
            <h1>Ouvidoria Online</h1>
            <nav>
                <span class="saudacao">Olá, <?php echo htmlspecialchars($primeiroNome); ?></span>

                <a href="paginicial.php">Página inicial</a>

                <?php if ($tipoUsuario === 'admin'): ?>
                    <a href="admin.php" class="btn-admin">Registro de admin</a>
                <?php endif; ?>

                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>
    <div class="form-container">
        <h2>Registrar Manifestação</h2>
        <form action="salvar_manifesto.php" method="POST">
            <?php echo campo_csrf(); ?>
            <h3>Dados do Usuário</h3>
            <label>Nome Completo:</label>
            <input type="text" name="nome" required placeholder="Seu nome completo">
            <label>E-mail:</label>
            <input type="email" name="email" required placeholder="Seu e-mail">
            <label>Telefone (opcional):</label>
            <input type="text" name="telefone" placeholder="(XX) 9XXXX-XXXX">
            <hr>
            <h3>Dados da Manifestação</h3>
            <label>Tipo de Manifestação:</label>
            <select name="tipo" required>
                <option value="">Selecione.</option>
                <option value="reclamacao">Reclamação</option>
                <option value="denuncia">Denúncia</option>
                <option value="elogio">Elogio</option>
                <option value="sugestao">Sugestão</option>
                <option value="solicitacao">Solicitação</option>
            </select>
            <label>Título da Manifestação:</label>
            <input type="text" name="titulo" required placeholder="Resumo do assunto">
            <label>Descreva sua Manifestação:</label>
            <textarea name="descricao" rows="6" required></textarea>
            <button type="submit">Enviar Manifestação</button>
        </form>
        <div class="link-login">
            <a href="paginicial.php">Voltar para Início</a>
        </div>
    </div>
    <footer>
        <p>&copy; © 2025 Ouvidoria Online — Projeto do curso de Análise e Desenvolvimento de Sistemas da Unipê.</p>
    </footer>

</body>
</html>
