<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Token contra envio de formulário por outro site (CSRF)
function campo_csrf() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function exigir_csrf() {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Formulário expirado. Volte, recarregue a página e tente de novo.');
    }
}

// Lê um campo de texto do formulário (ignora listas enviadas no lugar de texto)
function campo($nome, $limite = 150) {
    $valor = $_POST[$nome] ?? '';
    return is_string($valor) ? mb_substr(trim($valor), 0, $limite) : '';
}
