<?php
require_once 'config.php';

// Definir variáveis específicas da página
$page_title = 'Início';
$page_description = 'Consultoria estratégica para pequenos e médios negócios. Soluções em processos, dados, experiência do cliente e ferramentas tecnológicas.';

// Incluir cabeçalho
include 'includes/header.php';
?>

    <!-- Seção Principal -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>LBP START WEB</h1>
                <p class="slogan">Consultoria estratégica para pequenos e médios negócios em Campo Mourão-PR</p>
                <p class="description">
                    Oferecemos soluções personalizadas para pequenas e médias empresas e profissionais autônomos, 
                    com foco em processos, dados, experiência do cliente e ferramentas tecnológicas.
                </p>
                <a href="contato.php" class="cta-button">Solicite um Diagnóstico Gratuito</a>
            </div>
        </div>
    </section>

 <!-- Call to Action -->
    <section class="portfolio-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Seu Negócio Será Gerenciar Com Maior Facilidade</h2>
                <p>Agende uma conversa gratuita e descubra como podemos transformar seus desafios em resultados.</p>
                <div class="cta-buttons">
                    <a href="contato.php" class="cta-button primary">Agendar Diagnóstico Gratuito</a>
                    <a href="servicos.php" class="cta-button secondary">Ver Nossos Serviços</a>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
