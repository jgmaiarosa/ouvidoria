<?php
require_once 'seguranca.php';
require_once 'conexao.php';
if (!isset($_SESSION['user']) || ($_SESSION['tipo'] ?? 'usuario') !== 'admin'){
    header("Location: paginicial.php");
    exit;
}
$primeiroNome = $_SESSION['primeiro_nome'] ?? explode(' ', $_SESSION['nome'])[0];
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_reclamacao'])){
    exigir_csrf();
    $id_reclamacao = (int)$_POST['id_reclamacao'];
    $novo_status = campo('status', 20);
    if (!in_array($novo_status, ['Aberta', 'Em análise', 'Respondida', 'Encerrada'], true)) {
        $novo_status = 'Aberta';
    }
    $resposta = campo('resposta', 5000) ?: null;
    $stmt = mysqli_prepare($conexao, 'UPDATE reclamacoes SET status = ?, resposta = ?, data_resposta = IF(? IS NULL, NULL, NOW()) WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'sssi', $novo_status, $resposta, $resposta, $id_reclamacao);
    mysqli_stmt_execute($stmt);
}
$sql = "SELECT id, nome, email, telefone, assunto, mensagem, status, data_envio, resposta, data_resposta
        FROM reclamacoes
        ORDER BY data_envio DESC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Ouvidoria Online</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<header>
    <div class="topo">
        <h1>Ouvidoria Online</h1>
        <nav>
            <span class="saudacao">Olá, <?php echo htmlspecialchars($primeiroNome); ?></span>
            <a href="paginicial.php">Página inicial</a>
            <a href="logout.php">Sair</a>
        </nav>
    </div>
</header>
<main>
    <section class="bloco-admin">
        <h2 class="titulo-pagina">Painel Administrativo</h2>
        <p class="descricao-pagina">Aqui você pode ler, responder e alterar o status das manifestações.</p>
        <?php if (mysqli_num_rows($resultado) > 0): ?>
            <?php while ($rec = mysqli_fetch_assoc($resultado)): ?>
                <div class="card-reclamacao">
                    <div class="cabecalho-card">
                        <strong>#<?php echo $rec['id']; ?></strong> —
                        <?php echo htmlspecialchars($rec['assunto']); ?>
                    </div>
                    <div class="info-autor">
                        <p><strong>Nome:</strong> <?php echo htmlspecialchars($rec['nome']); ?></p>
                        <p><strong>E-mail:</strong> <?php echo htmlspecialchars($rec['email']); ?></p>
                        <?php if (!empty($rec['telefone'])): ?>
                            <p><strong>Telefone:</strong> <?php echo htmlspecialchars($rec['telefone']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="mensagem-card">
                        <?php echo nl2br(htmlspecialchars($rec['mensagem'])); ?>
                    </div>
                    <div class="rodape-card">
                        <p><strong>Status atual:</strong> <?php echo htmlspecialchars($rec['status']); ?></p>
                        <p><strong>Data envio:</strong>
                            <?php echo date('d/m/Y H:i', strtotime($rec['data_envio'])); ?>
                        </p>
                        <?php if (!empty($rec['data_resposta'])): ?>
                            <p><strong>Respondido em:</strong>
                                <?php echo date('d/m/Y H:i', strtotime($rec['data_resposta'])); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <form method="POST" class="form-admin">
                        <?php echo campo_csrf(); ?>
                        <input type="hidden" name="id_reclamacao" value="<?php echo $rec['id']; ?>">
                        <label>Status:</label>
                        <select name="status">
                            <?php
                            $statusList = ["Aberta","Em análise","Respondida","Encerrada"];
                            foreach ($statusList as $st):
                            ?>
                                <option value="<?php echo $st; ?>" <?php echo ($rec['status']===$st?'selected':''); ?>>
                                    <?php echo $st; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label>Resposta do Admin:</label>
                        <textarea name="resposta" rows="4" placeholder="Digite a resposta..."><?php
                            echo htmlspecialchars($rec['resposta'] ?? '');
                        ?></textarea>
                        <button type="submit">Salvar Alterações</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">Nenhuma manifestação registrada.</p>
        <?php endif; ?>
    </section>
</main>
<footer>
    © 2025 Ouvidoria Online — Projeto do curso de Análise e Desenvolvimento de Sistemas da Unipê.
</footer>
</body>
</html>
