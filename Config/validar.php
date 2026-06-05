<?php
function iniciarSessao() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function exigirLogin() {
    iniciarSessao();

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../Views/login.php");
        exit;
    }
}

function exigirPermissaoMinima($nivelMinimo) {
    iniciarSessao();

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: /Views/Login.php");
        exit;
    }

    if (!isset($_SESSION['permissao'])) {
        http_response_code(403);
        echo "Acesso negado. <a href='/index.php'>Clique aqui para voltar a tela principal.</a>";
        exit;
    }

    $nivelUsuario = (int) filter_var($_SESSION['permissao'], FILTER_SANITIZE_NUMBER_INT);
    $nivelRequerido = (int) filter_var($nivelMinimo, FILTER_SANITIZE_NUMBER_INT);

    // lógica: usuário precisa ser >= nível exigido
    if ($nivelUsuario < $nivelRequerido) {
        http_response_code(403);
        echo "Acesso negado. <a href='/index.php'>Clique aqui para voltar a tela principal.</a>";
        exit;
    }
}
