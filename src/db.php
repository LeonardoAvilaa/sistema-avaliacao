<?php
require_once __DIR__ . '/config.php';


$conn = pg_connect(
    "host=" . DB_HOST .
    " port=" . DB_PORT .
    " dbname=" . DB_NAME .
    " user=" . DB_USER .
    " password=" . DB_PASS
);

// Verifica se deu certo
if (!$conn) {
    die(APP_DEBUG
        ? "Erro ao conectar ao banco de dados: " . pg_last_error()
        : "Erro interno. Contate o administrador."
    );
}
