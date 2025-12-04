<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../funcoes.php';

header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id_dispositivo'], $data['respostas'])) {
    echo json_encode(['erro' => 'Dados inválidos.']);
    exit;
}

$id_dispositivo = intval($data['id_dispositivo']);
$respostas = $data['respostas'];
$feedback = trim($data['feedback'] ?? '');

foreach ($respostas as $id_pergunta => $nota) {
    $sql = "INSERT INTO avaliacoes (id_dispositivo, id_pergunta, resposta, feedback, data_hora)
            VALUES ($1, $2, $3, $4, NOW())";
    pg_query_params($conn, $sql, [$id_dispositivo, $id_pergunta, $nota, $feedback]);
}

echo json_encode(['mensagem' => 'Avaliação registrada com sucesso!']);
