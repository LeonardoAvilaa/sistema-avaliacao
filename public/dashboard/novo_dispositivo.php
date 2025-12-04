<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Se o formulário foi enviado, trata o cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $setor = trim($_POST['setor'] ?? '');

    if ($nome !== '' && $setor !== '') {
        criar_dispositivo($nome, $setor);
        redirecionar('dispositivos.php');
    } else {
        $erro = "⚠️ Todos os campos devem ser preenchidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Dispositivo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Novo Dispositivo</h1>

    <?php if (!empty($erro)): ?>
        <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome do dispositivo:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="setor">Setor:</label><br>
        <input type="text" id="setor" name="setor" required><br><br>

        <button type="submit">Salvar</button>
    </form>

    <br>
    <a href="dispositivos.php">⬅ Voltar</a>
</div>
</body>
</html>
