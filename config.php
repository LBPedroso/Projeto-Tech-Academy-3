<?php
// Configurações do site
define('SITE_NAME', 'LBP START WEB');
define('SITE_URL', 'http://localhost/lbp-startweb');
define('BASE_PATH', __DIR__);

// Dados da empresa
define('COMPANY_NAME', 'LBP START WEB');
define('COMPANY_ADDRESS', 'Campo Mourão - PR');
define('COMPANY_PHONE', '(44) 99968-0220');
define('COMPANY_WHATSAPP', '5544999680220');
define('COMPANY_EMAIL', 'contato@lbpstartweb.com.br');

// Configurações de email (para o formulário de contato)
define('CONTACT_EMAIL', 'contato@lbpstartweb.com.br');
define('SMTP_HOST', 'smtp.gmail.com'); // ou seu provedor SMTP
define('SMTP_PORT', 587);
define('SMTP_USERNAME', ''); // seu email SMTP
define('SMTP_PASSWORD', ''); // sua senha SMTP

// Configurações de banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'lbp_startweb');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configurações de desenvolvimento vs produção
define('ENVIRONMENT', 'development'); // 'development' ou 'production'

if (ENVIRONMENT === 'development') {
    // Configurações para desenvolvimento local
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // Configurações para produção
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL & ~E_NOTICE);
}

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Iniciar sessão se ainda não foi iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Função para incluir arquivos de forma segura
function safe_include($file) {
    $path = BASE_PATH . '/' . $file;
    if (file_exists($path)) {
        include $path;
    } else {
        echo "<!-- Arquivo não encontrado: $file -->";
    }
}

// Função para sanitizar dados de entrada
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Função para validar email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
?>
