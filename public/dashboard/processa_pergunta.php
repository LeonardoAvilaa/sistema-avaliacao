<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/funcoes.php';
require_once __DIR__ . '/../../src/perguntas.php';

// garante que o usuário está autenticado
verifica_login();

// Captura ação
$acao = $_REQUEST['acao'] ?? '';

switch ($acao) {
    case 'nova':
        $texto = trim($_POST['texto'] ?? '');
        $dispositivos = $_POST['dispositivos'] ?? [];
        criar_pergunta($texto, $dispositivos);
        break;

    case 'editar':
        $id = intval($_POST['id'] ?? 0);
        $texto = trim($_POST['texto'] ?? '');
        $dispositivos = $_POST['dispositivos'] ?? [];
        editar_pergunta($id, $texto, $dispositivos);
        break;

    case 'status':
        $id = intval($_GET['id'] ?? 0);
        alternar_status_pergunta($id);
        break;

    case 'deletar':
        $id = intval($_GET['id'] ?? 0);
        excluir_pergunta($id);
        break;
}

redirecionar('perguntas.php');
