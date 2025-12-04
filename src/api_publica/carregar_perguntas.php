<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../funcoes.php';

header('Content-Type: application/json; charset=utf-8');

$id_dispositivo = $_GET['device'] ?? null;

/* ===========================================================
    SE device = auto → retornar o ID do menor dispositivo ativo
   =========================================================== */
if ($id_dispositivo === "auto") {
    $sql = "SELECT id_dispositivo 
            FROM dispositivos 
            WHERE ativo = TRUE
            ORDER BY id_dispositivo 
            LIMIT 1";

    $res = pg_query($conn, $sql);
    $row = pg_fetch_assoc($res);

    echo json_encode([
        "menor_id" => $row['id_dispositivo'] ?? null
    ]);
    exit;
}

/* ===========================================================
    Se NÃO vier nenhum device → erro
   =========================================================== */
if (!$id_dispositivo) {
    echo json_encode(['erro' => 'Dispositivo não informado.']);
    exit;
}

/* ===========================================================
    Carregar perguntas normalmente
   =========================================================== */
$sql = "SELECT p.id_pergunta, p.texto
        FROM perguntas p
        JOIN dispositivos_perguntas dp ON p.id_pergunta = dp.id_pergunta
        WHERE dp.id_dispositivo = $1 AND p.status = TRUE
        ORDER BY p.id_pergunta";

$res = pg_query_params($conn, $sql, [$id_dispositivo]);
$perguntas = pg_fetch_all($res) ?: [];

echo json_encode($perguntas);
