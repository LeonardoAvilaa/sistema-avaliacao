<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/perguntas.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// 🔹 Obtém o ID da pergunta
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pergunta = buscar_pergunta($id);

if (!$pergunta) {
    echo "<p>❌ Pergunta não encontrada.</p>";
    exit;
}

// 🔹 Busca todos os dispositivos ativos
$dispositivos = listar_dispositivos_ativos();

// 🔹 Busca dispositivos vinculados a essa pergunta
$vinculados = dispositivos_da_pergunta($id);

// 🔹 Se enviou o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = limpar_texto($_POST['texto']);
    $selecionados = $_POST['dispositivos'] ?? [];

    editar_pergunta($id, $texto, $selecionados);
    redirecionar('perguntas.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Pergunta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Editar Pergunta</h1>

    <form method="POST">
        <label for="texto">Texto da Pergunta:</label><br>
        <textarea name="texto" id="texto" rows="4" required><?= htmlspecialchars($pergunta['texto']) ?></textarea>
        <br><br>

        <label>Vincular a dispositivos:</label><br>
        <?php foreach ($dispositivos as $d): ?>
            <?php $checked = in_array($d['id_dispositivo'], $vinculados) ? 'checked' : ''; ?>
            <label>
                <input type="checkbox" name="dispositivos[]" value="<?= $d['id_dispositivo'] ?>" <?= $checked ?>>
                <?= htmlspecialchars($d['nome']) ?>
            </label><br>
        <?php endforeach; ?>

        <br>
        <button type="submit">Salvar Alterações</button>
        <a href="perguntas.php">Cancelar</a>
    </form>
</div>
</body>
</html>
