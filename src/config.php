<?php

// Configurações globais do sistema

// Configurações de ambiente
define('APP_NAME', 'Sistema de Avaliação');
define('APP_DEBUG', true); // se true, mostra erros do PHP

// Credenciais do banco de dados
define('DB_HOST', 'localhost');
define('DB_PORT', '5433');
define('DB_NAME', 'sistema_avaliacao');
define('DB_USER', 'postgres');
define('DB_PASS', 'postgres');

// Caminhos importantes
define('BASE_PATH', __DIR__);
define('SRC_PATH', BASE_PATH . '/src');
define('PUBLIC_PATH', BASE_PATH . '/public');
