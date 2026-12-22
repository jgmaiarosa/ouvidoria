<?php
if (!isset($_SESSION)){
    session_start();
}
// limpa todos os dados da sessão
session_unset();
session_destroy();
// volta pro login
header("Location: index.php");
exit;
?>