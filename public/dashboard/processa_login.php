<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/funcoes.php';

// Captura credenciais do formulário
$usuario = trim($_POST['login'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if (!$usuario || !$senha) {
    redirecionar('login.php?erro=1');
}

// Tenta autenticar
if (login_admin($usuario, $senha)) {
    redirecionar('dashboard.php');
} else {
    redirecionar('login.php?erro=1');
}
