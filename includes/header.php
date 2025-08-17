<?php
if (!defined('SITE_NAME')) {
    require_once 'config.php';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME . ' - Consultoria Estratégica para PMEs'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Consultoria estratégica para pequenos e médios negócios. Soluções em processos, dados, experiência do cliente e ferramentas tecnológicas.'; ?>">
    <link rel="stylesheet" href="css/style.css">
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Cabeçalho -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <img src="img/Logo LBP StartWeb.jpeg" alt="Logo LBP START WEB">
                    <h1>LBP START WEB</h1>
                </a>
                <ul class="nav-menu">
                    <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>Início</a></li>
                    <li><a href="sobre.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'sobre.php') ? 'class="active"' : ''; ?>>Sobre</a></li>
                    <li><a href="servicos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'servicos.php') ? 'class="active"' : ''; ?>>Serviços</a></li>
                    <li><a href="contato.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'contato.php') ? 'class="active"' : ''; ?>>Contato</a></li>
                    <li><a href="diagnostico.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'diagnostico.php') ? 'class="active"' : ''; ?>>Diagnóstico</a></li>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>
    <script src="js/script.js"></script>
