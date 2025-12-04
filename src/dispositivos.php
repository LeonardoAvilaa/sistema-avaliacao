<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';


// Lista todos os dispositivos

function listar_dispositivos() {
    global $conn;
    $sql = "SELECT * FROM dispositivos ORDER BY id_dispositivo";
    $res = pg_query($conn, $sql);
    return pg_fetch_all($res) ?: [];
}

// Lista apenas dispositivos ativos (para vincular perguntas)
function listar_dispositivos_ativos() {
    global $conn;
    $sql = "SELECT id_dispositivo, nome FROM dispositivos WHERE ativo = TRUE ORDER BY nome";
    $res = pg_query($conn, $sql);
    return pg_fetch_all($res) ?: [];
}

// Busca um dispositivo específico
function buscar_dispositivo($id) {
    global $conn;
    $sql = "SELECT * FROM dispositivos WHERE id_dispositivo = $1";
    $res = pg_query_params($conn, $sql, [$id]);
    return pg_fetch_assoc($res) ?: null;
}

// Alterna o status ativo/inativo
function alternar_status_dispositivo($id) {
    global $conn;
    $sql = "UPDATE dispositivos SET ativo = NOT ativo WHERE id_dispositivo = $1";
    pg_query_params($conn, $sql, [$id]);
}

// Exclui um dispositivo e seus vínculos
function excluir_dispositivo($id) {
    global $conn;

    // Remove vínculos antes de excluir o dispositivo
    pg_query_params($conn, "DELETE FROM dispositivos_perguntas WHERE id_dispositivo = $1", [$id]);

    // Exclui o dispositivo
    pg_query_params($conn, "DELETE FROM dispositivos WHERE id_dispositivo = $1", [$id]);
}

// Cria um novo dispositivo
function criar_dispositivo($nome, $setor) {
    global $conn;
    $sql = "INSERT INTO dispositivos (nome, setor, ativo) VALUES ($1, $2, TRUE)";
    pg_query_params($conn, $sql, [$nome, $setor]);
}

// Edita um dispositivo existente
function editar_dispositivo($id, $nome, $setor) {
    global $conn;
    $sql = "UPDATE dispositivos SET nome = $1, setor = $2 WHERE id_dispositivo = $3";
    pg_query_params($conn, $sql, [$nome, $setor, $id]);
}