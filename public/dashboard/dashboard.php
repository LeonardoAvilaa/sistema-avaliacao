<?php
require_once __DIR__ . '/../../src/auth.php';
verifica_login();
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Painel Administrativo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['admin']['nome']) ?>!</h1>
    <p>Escolha uma das opções abaixo:</p>

    <ul>
        <li><a href="perguntas.php" class="btn">Gerenciar Perguntas</a></li>
        <li><a href="dispositivos.php" class="btn">Gerenciar Dispositivos</a></li>
        <li><a href="resultados.php" class="btn">Ver Resultados</a></li>
        <li><a href="logout.php" class="btn">Sair</a></li>
    </ul>
</div>
</body>
</html>
