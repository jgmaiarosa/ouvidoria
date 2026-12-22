<?php
require_once 'seguranca.php';
require_once 'conexao.php';
$logado = isset($_SESSION['user']);
$primeiroNome = $logado
    ? ($_SESSION['primeiro_nome'] ?? explode(' ', $_SESSION['nome'])[0])
    : '';
$tipoUsuario = $logado ? ($_SESSION['tipo'] ?? 'usuario') : '';
$sql = "SELECT id, nome, email, assunto, mensagem, data_envio, status
        FROM reclamacoes
        ORDER BY data_envio DESC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manifestações Públicas - Ouvidoria Online</title>
    <link rel="stylesheet" href="reclamacoesfeitas.css">
</head>
<body>
<header>
    <div class="topo">
        <h1>Ouvidoria Online</h1>
        <nav>
            <?php if ($logado): ?>
                <span class="saudacao">Olá, <?php echo htmlspecialchars($primeiroNome); ?></span>
                <a href="paginicial.php">Página inicial</a>
                <?php if ($tipoUsuario === 'admin'): ?>
                    <a href="admin.php">Painel Admin</a>
                <?php endif; ?>
                <a href="logout.php">Sair</a>
            <?php else: ?>
                <a href="index.php">Entrar</a>
                <a href="index.php?mode=cadastro">Criar Conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
    <main>
        <section class="bloco-reclamacoes">
            <h2 class="titulo-pagina">Manifestações Recentes</h2><br>
            <p class="descricao-pagina">
                Aqui você pode visualizar as manifestações já registradas em nosso sistema.
            </p><br>
            <div class="tabela-container">
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <table class="tabela-reclamacoes">
                        <thead>
                            <tr>
                                <th>Nome do autor</th>
                                <th>Assunto</th>
                                <th>Mensagem</th>
                                <th>Data de envio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($reclamacao = mysqli_fetch_assoc($resultado)): ?>
                                <tr class="linha-reclamacao">
                                    <td class="col-nome">
                                        <?php echo htmlspecialchars($reclamacao['nome']); ?>
                                    </td>
                                    <td class="col-assunto">
                                        <?php echo htmlspecialchars($reclamacao['assunto']); ?>
                                    </td>
                                    <td class="col-mensagem">
                                        <span class="mensagem">
                                            <?php echo nl2br(htmlspecialchars($reclamacao['mensagem'])); ?>
                                        </span>
                                    </td>
                                    <td class="col-data">
                                        <?php
                                            if (!empty($reclamacao['data_envio'])){
                                                echo date('d/m/Y H:i', strtotime($reclamacao['data_envio']));
                                            } else {
                                                echo "-";
                                            }
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="empty-message">Nenhuma reclamação cadastrada até o momento.</p>
                <?php endif; ?>
            </div>
            <div class="acoes-rodape">
                <br>
                <a href="paginicial.php" class="btn-voltar">
                    ← Voltar para a página inicial
                </a>
            </div>
        </section>
    </main>
    <footer>
        © 2025 Ouvidoria Online — Projeto do curso de Análise e Desenvolvimento de Sistemas da Unipê.
    </footer>
</body>
</html>
