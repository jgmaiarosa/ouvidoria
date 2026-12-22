<?php
require_once 'seguranca.php';
require_once 'conexao.php';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['error_message']);

if (($_POST['form_tipo'] ?? '') === 'login') {
    exigir_csrf();
    $email = campo('email');
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    $stmt = mysqli_prepare($conexao, 'SELECT id, nome, senha, tipo FROM usuarios WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($senha, $user['senha'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['id'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['primeiro_nome'] = explode(' ', trim($user['nome']))[0];
        $_SESSION['tipo'] = $user['tipo'];
        header('Location: paginicial.php');
    } else {
        $_SESSION['error_message'] = 'E-mail ou senha incorretos';
        header('Location: index.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ouvidoria - Login</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>
<body>
 <?php
// verifica sinal da pagina inicial para abrir a aba de cadastro
$classe_extra = (isset($_GET['mode']) && $_GET['mode'] == 'cadastro') ? 'right-panel-active' : '';
?>
<div class="container <?php echo $classe_extra; ?>" id="container"> 
     <div class="form-container sign-up-container">
      <form id="form-cadastro" class="form" action="registrar.php" method="post">
        <?php echo campo_csrf(); ?>
        <h2 class="title title-second">Crie sua Conta</h2>
        <p class="description">Use seu e-mail para se registrar e fazer sua manifestação.</p>
        <label class="label-input">
          <i class="fa-solid fa-user"></i>
          <input type="text" name="nome" placeholder="Nome Completo" required />
        </label>
        <label class="label-input">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" name="email" placeholder="Seu melhor e-mail" required />
        </label>
        <label class="label-input">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="senha" placeholder="Senha (8 ou mais caracteres)" minlength="8" required />
        </label>
        <button class="btn btn-second">Registrar</button>
      </form>
    </div>
    <div class="form-container sign-in-container">
      <form id="form-login" class="form" action="" method="post">
        <input type="hidden" name="form_tipo" value="login">
        <?php echo campo_csrf(); ?>
        <h2 class="title title-second">Acessar minha conta</h2>
        <p class="description">Acesse para acompanhar suas manifestações.</p>
        <?php if($error_message != ''): ?>
            <p style="color: red; font-size: 0.9em;"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <label class="label-input">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" name="email" placeholder="E-mail" required />
        </label>
        <label class="label-input">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="senha" placeholder="Senha" required />
        </label>
        <a class="forgot-link" href="#">Esqueceu a senha?</a>
        <button class="btn btn-second">Entrar</button>
      </form>
    </div> 
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h2 class="title title-welcome">Já tem uma conta?</h2>
          <p class="description">Faça login para registrar ou acompanhar suas manifestações.</p>
          <button class="btn btn-primary" id="signIn">Entrar</button>
        </div>
        <div class="overlay-panel overlay-right">
          <h2 class="title title-welcome">Olá, Cidadão!</h2>
          <p class="description">Ainda não tem conta? Registre-se aqui para abrir uma nova manifestação ou fazer uma sugestão.</p>
          <button class="btn btn-primary" id="signUp">Registrar</button>
        </div>
      </div>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>