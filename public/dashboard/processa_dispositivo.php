<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Captura a ação
$acao = $_REQUEST['acao'] ?? '';

switch ($acao) {
    case 'novo':
        $nome = trim($_POST['nome'] ?? '');
        $setor = trim($_POST['setor'] ?? '');
        if ($nome && $setor) {
            criar_dispositivo($nome, $setor);
        }
        break;

    case 'editar':
        $id = intval($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $setor = trim($_POST['setor'] ?? '');
        if ($id && $nome && $setor) {
            editar_dispositivo($id, $nome, $setor);
        }
        break;

    case 'status':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            alternar_status_dispositivo($id);
        }
        break;

    case 'excluir':
        $id = intval($_GET['id'] ?? 0);
        if ($id) {
            excluir_dispositivo($id);
        }
        break;
}

redirecionar('dispositivos.php');
