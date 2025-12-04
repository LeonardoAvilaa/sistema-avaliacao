<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Lista dispositivos ativos
$dispositivos = listar_dispositivos_ativos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Pergunta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Nova Pergunta</h1>
    
    <form action="../../src/perguntas.php" method="POST">
        <input type="hidden" name="acao" value="nova">

        <label for="texto">Texto da Pergunta:</label><br>
        <textarea name="texto" id="texto" rows="4" required></textarea><br><br>

        <label>Vincular a dispositivos:</label><br>
        <?php if (count($dispositivos) > 0): ?>
            <?php foreach ($dispositivos as $disp): ?>
                <label>
                    <input type="checkbox" name="dispositivos[]" value="<?= $disp['id_dispositivo'] ?>">
                    <?= htmlspecialchars($disp['nome']) ?>
                </label><br>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: gray;">Nenhum dispositivo ativo encontrado.</p>
        <?php endif; ?>

        <br>
        <button type="submit">Salvar</button>
    </form>

    <br>
    <a href="perguntas.php">⬅ Voltar</a>
</div>
</body>
</html>
