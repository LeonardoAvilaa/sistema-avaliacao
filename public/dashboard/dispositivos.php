<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';

// garante que o usuário está autenticado
verifica_login();

// Carrega os dispositivos do banco
$dispositivos = listar_dispositivos();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dispositivos - Painel Administrativo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Gerenciar Dispositivos</h1>

        <a href="novo_dispositivo.php">➕ Novo Dispositivo</a> |
        <a href="dashboard.php">⬅ Voltar</a>
        <hr>

        <table border="1" width="100%" cellpadding="6">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Setor</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($dispositivos as $d): ?>
                <tr>
                    <td><?= $d['id_dispositivo'] ?></td>
                    <td><?= htmlspecialchars($d['nome']) ?></td>
                    <td><?= htmlspecialchars($d['setor']) ?></td>
                    <td><?= $d['ativo'] === 't' ? 'Ativo' : 'Inativo' ?></td>
                    <td>
                        <a href="editar_dispositivo.php?id=<?= $d['id_dispositivo'] ?>">✏️ Editar</a> |
                        <a href="processa_dispositivo.php?acao=status&id=<?= $d['id_dispositivo'] ?>">🔁 Alternar Status</a> |
                        <a href="excluir_dispositivo.php?id=<?= $d['id_dispositivo'] ?>"
                            onclick="return confirm('Tem certeza que deseja excluir este dispositivo?')">🗑️ Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
