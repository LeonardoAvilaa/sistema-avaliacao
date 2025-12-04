<?php
// Funções auxiliares gerais

// Verifica se está no modo debug (usa constante do config.php)
function debug($msg) {
    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo "<pre style='background:#222;color:#0f0;padding:10px'>";
        print_r($msg);
        echo "</pre>";
    }
}

// Sanitiza texto para evitar XSS e SQL injection básica
function limpar_texto($texto) {
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}

// Redireciona de forma segura
function redirecionar($url) {
    header("Location: $url");
    exit();
}

// Verifica se o valor é um número válido
function numero_valido($valor) {
    return isset($valor) && is_numeric($valor);
}

// Formata data/hora padrão brasileiro
function formatar_data($timestamp) {
    if (!$timestamp) return '';
    return date('d/m/Y H:i', strtotime($timestamp));
}
