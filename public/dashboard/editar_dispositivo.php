<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Obtém o ID pela URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Busca o dispositivo atual
$dispositivo = buscar_dispositivo($id);

if (!$dispositivo) {
    echo "<p>❌ Dispositivo não encontrado.</p>";
    exit;
}

// Processa o envio do formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = limpar_texto($_POST['nome']);
    $setor = limpar_texto($_POST['setor']);

    editar_dispositivo($id, $nome, $setor);

    redirecionar('dispositivos.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Dispositivo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Editar Dispositivo</h1>

    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?= htmlspecialchars($dispositivo['nome']) ?>" required><br><br>

        <label>Setor:</label><br>
        <input type="text" name="setor" value="<?= htmlspecialchars($dispositivo['setor']) ?>" required><br><br>

        <button type="submit">Salvar Alterações</button>
        <a href="dispositivos.php">Cancelar</a>
    </form>
</div>
</body>
</html>
