<?php
/**
 * Configurações específicas para XAMPP
 * Use este arquivo para testar localmente
 */

// Configurações do Banco de Dados para XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // Usuário padrão do XAMPP
define('DB_PASS', '');               // Senha vazia por padrão no XAMPP
define('DB_NAME', 'lbp_startweb');

// Configurações de Email (para teste local)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 25);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_FROM', 'contato@lbpstartweb.local');
define('SMTP_FROM_NAME', 'LBP StartWeb - Local');

// Configurações do Sistema
define('SITE_URL', 'http://localhost/lbp-startweb');
define('ADMIN_EMAIL', 'admin@lbpstartweb.local');
define('DEBUG_MODE', true);

// Configurações de Segurança (relaxadas para desenvolvimento)
define('SESSION_TIMEOUT', 3600); // 1 hora
define('MAX_LOGIN_ATTEMPTS', 10);

// Configurações de Upload
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_PATH', __DIR__ . '/uploads/');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações de desenvolvimento
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
}
?>
