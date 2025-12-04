<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funcoes.php';

// Garante que a sessão está ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Faz login do administrador
function login_admin($login, $senha)
{
    global $conn;

    $sql = "SELECT id_usuario, nome, login, senha FROM usuarios WHERE login = $1 LIMIT 1";
    $result = pg_query_params($conn, $sql, [$login]);

    if ($result && $row = pg_fetch_assoc($result)) {
        // Verifica senha hash
        if (password_verify($senha, $row['senha'])) {
            $_SESSION['admin'] = [
                'id_usuario' => $row['id_usuario'],
                'nome' => $row['nome'],
                'login' => $row['login']
            ];
            return true;
        }
    }

    return false;
}

// verifica se o admin está logado
function admin_logado()
{
    return isset($_SESSION['admin']);
}

// protege páginas restritas
function verifica_login()
{
    if (!admin_logado()) {
        redirecionar('login.php');
    }
}

// faz logout e encerra sessão
function logout_admin()
{
    session_unset();
    session_destroy();
    redirecionar('login.php');
}
