<?php
require_once 'config.php';

// Definir código de resposta HTTP 404
http_response_code(404);

// Definir variáveis específicas da página
$page_title = 'Página não encontrada';
$page_description = 'A página que você procura não foi encontrada. Volte para o início ou navegue por nossos serviços.';

// Incluir cabeçalho
include 'includes/header.php';
?>

    <!-- Hero da Página 404 -->
    <section class="error-hero">
        <div class="container">
            <div class="error-content">
                <div class="error-code">404</div>
                <h1>Oops! Página não encontrada</h1>
                <p>A página que você está procurando não existe ou foi movida.</p>
                
                <div class="error-actions">
                    <a href="index.php" class="error-btn primary">Voltar ao Início</a>
                    <a href="contato.php" class="error-btn secondary">Entre em Contato</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Navegação Útil -->
    <section class="helpful-links">
        <div class="container">
            <h2>Talvez você esteja procurando:</h2>
            <div class="links-grid">
                <div class="link-card">
                    <div class="link-icon">🏠</div>
                    <h3>Página Inicial</h3>
                    <p>Conheça nossos serviços e diferenciais</p>
                    <a href="index.php">Ir para Início</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">📋</div>
                    <h3>Nossos Serviços</h3>
                    <p>Veja todas as soluções que oferecemos</p>
                    <a href="servicos.php">Ver Serviços</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">📊</div>
                    <h3>Cases de Sucesso</h3>
                    <p>Conheça nossos projetos realizados</p>
                    <a href="portfolio.php">Ver Portfolio</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">📞</div>
                    <h3>Contato</h3>
                    <p>Fale conosco ou agende um diagnóstico</p>
                    <a href="contato.php">Entrar em Contato</a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .error-hero {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
        }

        .error-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .error-code {
            font-size: 8rem;
            font-weight: bold;
            margin-bottom: 20px;
            opacity: 0.8;
        }

        .error-hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .error-hero p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .error-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .error-btn {
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .error-btn.primary {
            background: #27ae60;
            color: white;
        }

        .error-btn.secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .error-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .helpful-links {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .helpful-links h2 {
            text-align: center;
            margin-bottom: 50px;
            color: #2c3e50;
        }

        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .link-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .link-card:hover {
            transform: translateY(-5px);
        }

        .link-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .link-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .link-card p {
            color: #666;
            margin-bottom: 20px;
        }

        .link-card a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .link-card a:hover {
            color: #2980b9;
        }

        @media (max-width: 768px) {
            .error-code {
                font-size: 6rem;
            }

            .error-hero h1 {
                font-size: 2rem;
            }

            .error-actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>

<?php include 'includes/footer.php'; ?>
