<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// 🔹 Executa exclusão se ID for válido
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    excluir_dispositivo($id);
}

// 🔁 Redireciona de volta para a listagem
redirecionar('dispositivos.php');
