<?php
require_once __DIR__ . '/../../src/auth.php';

// se já estiver logado, redireciona direto
if (admin_logado()) {
    redirecionar('dashboard.php');
}

// se o formulário for enviado, tenta login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if (login_admin($login, $senha)) {
        redirecionar('dashboard.php');
    } else {
        $erro = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Painel Administrativo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h2>Painel Administrativo</h2>

    <form method="POST">
        <label for="login">Usuário:</label>
        <input type="text" id="login" name="login" required>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <?php if (!empty($erro)): ?>
        <p style="color: red;">Usuário ou senha incorretos!</p>
    <?php endif; ?>
</div>
</body>
</html>
