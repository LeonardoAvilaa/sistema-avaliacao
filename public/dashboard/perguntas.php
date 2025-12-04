<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/perguntas.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Carrega todas as perguntas do banco
$perguntas = listar_perguntas();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Gerenciar Perguntas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Gerenciar Perguntas</h1>

        <a href="nova_pergunta.php">➕ Nova Pergunta</a> |
        <a href="dashboard.php">🏠 Voltar</a>
        <hr>

        <table border="1" width="100%" cellpadding="6">
            <tr>
                <th>ID</th>
                <th>Pergunta</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>

            <?php if (count($perguntas) > 0): ?>
                <?php foreach ($perguntas as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['id_pergunta']) ?></td>
                        <td><?= htmlspecialchars($p['texto']) ?></td>
                        <td><?= $p['status'] === 't' ? 'Ativa' : 'Inativa' ?></td>
                        <td>
                            <a href="editar_pergunta.php?id=<?= $p['id_pergunta'] ?>">✏️ Editar</a> |
                            <a href="../../src/perguntas.php?acao=status&id=<?= $p['id_pergunta'] ?>">🔁 Alternar Status</a> |
                            <a href="../../src/perguntas.php?acao=excluir&id=<?= $p['id_pergunta'] ?>"
                                onclick="return confirm('Tem certeza que deseja excluir esta pergunta? Esta ação não poderá ser desfeita.');">
                                🗑️ Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Nenhuma pergunta cadastrada.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>