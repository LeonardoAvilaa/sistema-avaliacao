<?php
require_once __DIR__ . '/db.php';


// Retorna médias das avaliações por pergunta.
// Pode ser filtrado por ID de dispositivo.

function buscar_medias_por_pergunta($id_dispositivo = null)
{
    global $conn;

    $parametro = "WHERE 1=1";
    $params = [];

    if (!empty($id_dispositivo)) {
        $parametro .= " AND a.id_dispositivo = $1";
        $params[] = $id_dispositivo;
    }

    $sql = "
        SELECT p.id_pergunta, p.texto, ROUND(AVG(a.resposta), 1) AS media
        FROM avaliacoes a
        JOIN perguntas p ON p.id_pergunta = a.id_pergunta
        $parametro
        GROUP BY p.id_pergunta, p.texto
        ORDER BY p.id_pergunta;
    ";

    $res = empty($params)
        ? pg_query($conn, $sql)
        : pg_query_params($conn, $sql, $params);

    return pg_fetch_all($res) ?: [];
}

// Retorna os feedbacks textuais mais recentes (limite 20).
// Pode ser filtrado por ID de dispositivo.
function buscar_feedbacks($id_dispositivo = null)
{
    global $conn;

    $parametro = "";
    $params = [];

    if (!empty($id_dispositivo)) {
        $parametro = "AND a.id_dispositivo = $1";
        $params[] = $id_dispositivo;
    }

    $sql = "
        SELECT DISTINCT ON (feedback) feedback, data_hora
        FROM avaliacoes a
        WHERE feedback IS NOT NULL AND feedback <> ''
        $parametro
        ORDER BY feedback, data_hora DESC
        LIMIT 20;
    ";

    $res = empty($params)
        ? pg_query($conn, $sql)
        : pg_query_params($conn, $sql, $params);

    return pg_fetch_all($res) ?: [];
}
