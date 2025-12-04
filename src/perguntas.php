<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';

// Lista todas as perguntas

function listar_perguntas()
{
    global $conn;
    $sql = "SELECT * FROM perguntas ORDER BY id_pergunta";
    $res = pg_query($conn, $sql);
    return pg_fetch_all($res) ?: [];
}

// Cria uma nova pergunta e retorna seu ID
function criar_pergunta($texto, $dispositivos)
{
    global $conn;
    $sql = "INSERT INTO perguntas (texto, status) VALUES ($1, TRUE) RETURNING id_pergunta";
    $res = pg_query_params($conn, $sql, [$texto]);
    $nova = pg_fetch_assoc($res);
    $id_pergunta = $nova['id_pergunta'];

    // Vincula aos dispositivos
    foreach ($dispositivos as $id_disp) {
        pg_query_params($conn, "INSERT INTO dispositivos_perguntas (id_dispositivo, id_pergunta) VALUES ($1, $2)", [$id_disp, $id_pergunta]);
    }

    return $id_pergunta;
}

// Busca uma pergunta pelo ID

function buscar_pergunta($id)
{
    global $conn;
    $sql = "SELECT * FROM perguntas WHERE id_pergunta = $1";
    $res = pg_query_params($conn, $sql, [$id]);
    return pg_fetch_assoc($res) ?: null;
}

// Retorna os IDs de dispositivos vinculados a uma pergunta
function dispositivos_da_pergunta($id_pergunta)
{
    global $conn;
    $sql = "SELECT id_dispositivo FROM dispositivos_perguntas WHERE id_pergunta = $1";
    $res = pg_query_params($conn, $sql, [$id_pergunta]);
    $rows = pg_fetch_all($res) ?: [];
    return array_column($rows, 'id_dispositivo');
}

// Edita uma pergunta e atualiza vínculos de dispositivos
function editar_pergunta($id, $texto, $dispositivos)
{
    global $conn;

    $sql = "UPDATE perguntas SET texto = $1 WHERE id_pergunta = $2";
    pg_query_params($conn, $sql, [$texto, $id]);

    // Remove vínculos antigos
    pg_query_params($conn, "DELETE FROM dispositivos_perguntas WHERE id_pergunta = $1", [$id]);

    // Adiciona vínculos novos
    foreach ($dispositivos as $id_disp) {
        pg_query_params($conn, "INSERT INTO dispositivos_perguntas (id_dispositivo, id_pergunta) VALUES ($1, $2)", [$id_disp, $id]);
    }
}

// Alterna status ativo/inativo da pergunta
function alternar_status_pergunta($id)
{
    global $conn;
    $sql = "UPDATE perguntas SET status = NOT status WHERE id_pergunta = $1";
    pg_query_params($conn, $sql, [$id]);
}

// Exclui uma pergunta e seus vínculos
function excluir_pergunta($id)
{
    global $conn;
    // Exclui vínculos primeiro (para não deixar órfãos)
    pg_query_params($conn, "DELETE FROM dispositivos_perguntas WHERE id_pergunta = $1", [$id]);
    // Exclui a pergunta
    pg_query_params($conn, "DELETE FROM perguntas WHERE id_pergunta = $1", [$id]);
}

// Lista perguntas ativas de um dispositivo específico
function listar_perguntas_por_dispositivo($id_dispositivo)
{
    global $conn;
    $sql = "SELECT p.id_pergunta, p.texto
            FROM perguntas p
            JOIN dispositivos_perguntas dp ON p.id_pergunta = dp.id_pergunta
            WHERE dp.id_dispositivo = $1 AND p.status = TRUE
            ORDER BY p.id_pergunta";
    $res = pg_query_params($conn, $sql, [$id_dispositivo]);
    return pg_fetch_all($res) ?: [];
}

/* ============================================================
   🔸 BLOCO DE AÇÕES DIRETAS (executado ao enviar formulários)
   ============================================================ */
if (isset($_POST['acao']) || isset($_GET['acao'])) {
    $acao = $_POST['acao'] ?? $_GET['acao'];

    switch ($acao) {
        case 'nova':
            $texto = trim($_POST['texto']);
            $dispositivos = $_POST['dispositivos'] ?? [];
            criar_pergunta($texto, $dispositivos);
            break;

        case 'editar':
            $id = intval($_POST['id']);
            $texto = trim($_POST['texto']);
            $dispositivos = $_POST['dispositivos'] ?? [];
            editar_pergunta($id, $texto, $dispositivos);
            break;

        case 'status':
            $id = intval($_GET['id']);
            alternar_status_pergunta($id);
            break;

        case 'excluir':
            $id = intval($_GET['id']);
            excluir_pergunta($id);
            break;
    }

    // Redireciona de volta à lista de perguntas
    redirecionar('../public/dashboard/perguntas.php');
}
