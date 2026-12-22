<?php
require_once 'seguranca.php';
// Verifica se existe sessão, se nao houver, manda de volta pro login
if (!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}
// Primeiro nome
if (isset($_SESSION['primeiro_nome'])){
    $primeiroNome = $_SESSION['primeiro_nome'];
} else {
    $nomeCompleto = isset($_SESSION['nome']) ? $_SESSION['nome'] : '';
    $primeiroNome = trim($nomeCompleto);
    if ($primeiroNome !== '') {
        $partes = explode(' ', $primeiroNome);
        $primeiroNome = $partes[0];
    }
}
// Tipo do usuário
$tipoUsuario = isset($_SESSION['tipo']) ? $_SESSION['tipo'] : 'usuario';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina inicial</title>
    <link rel="stylesheet" href="paginicial.css">
</head>
<body>
  <header>
  <div class="topo">
    <h1>Ouvidoria Online</h1>
    <nav>
      <span class="saudacao">Olá, <?php echo htmlspecialchars($primeiroNome); ?></span>
      <a href="logout.php">Sair</a>
      <?php if ($tipoUsuario === 'admin'): ?>
        <a href="admin.php" class="btn-admin">Registro de admin</a>
      <?php endif; ?>
    </nav>
  </div>
  </header>
  <section class="reclamar">
    <h1>Fale, nós ouvimos.</h1>
    <p><h3>Registre reclamações, elogios ou dúvidas e acompanhe via protocolo.</h3></p>
    <p>Basta clicar no botão abaixo para fazer sua manifestação, precisaremos apenas dos dados da empresa e seu cadastro!</p>
    <a href="manifesto.php"><button>Registrar Reclamação</button></a>
    </section>
     <section class="visualizar">
        <h1>Você também pode visualizar outras manifestações feitas em nosso site!</h1>
        <p>Clique abaixo e confira outras manifestações de usuarios feitas recentemente!</p>
    <a href="reclamacoesfeitas.php"><button>Ver Manifestações Públicas</button></a>
    </section>
  <section class="infos">
    <div class="dados">
      <h1>Transparência</h1>
      <p>Quando publicadas, as manifestações ficam visíveis à comunidade, incentivando soluções.</p>
    </div>
    <div class="dados">
      <h1>Dados e confiabilidade</h1>
      <p>Protegemos seus dados, certificando de que apenas a empresa citada saiba quem é o autor da manifestação!</p>
    </div>
  </section>
  <footer>
    © 2025 Ouvidoria Online — Projeto do curso de Análise e Desenvolvimento de Sistemas da Unipê.
  </footer>
</body>
</html>