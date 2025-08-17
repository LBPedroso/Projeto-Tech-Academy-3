<?php
require_once 'config.php';

// Definir variáveis específicas da página
$page_title = 'Sobre';
$page_description = 'Conheça a LBP StartWeb, nossa história, missão e valores que nos guiam na busca pela excelência em consultoria estratégica.';

// Incluir cabeçalho
include 'includes/header.php';
?>

    <!-- Hero da Página Sobre -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <h1>Sobre a LBP StartWeb</h1>
                <p>Conheça nossa história, missão e valores que nos guiam na busca pela excelência em consultoria estratégica.</p>
            </div>
        </div>
    </section>

    <!-- Seção Sobre -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">Sobre a LBP StartWeb</h2>
            <div class="about-content">
                <div class="about-text">
                    <h3>Nossa Missão</h3>
                    <p>Oferecer consultoria e suporte estratégico para pequenas e médias empresas e profissionais autônomos, com foco em processos, dados, experiência do cliente e ferramentas tecnológicas.</p>
                    
                    <h3>Nossa Visão</h3>
                    <p>Ser o parceiro de referência para negócios que buscam eficiência e crescimento sustentável.</p>
                    
                    <div class="values">
                        <h3>Nossos Valores</h3>
                        <div class="values-grid">
                            <div class="value-item">
                                <span class="value-icon">⚡</span>
                                <span>Eficiência</span>
                            </div>
                            <div class="value-item">
                                <span class="value-icon">💡</span>
                                <span>Inovação</span>
                            </div>
                            <div class="value-item">
                                <span class="value-icon">📚</span>
                                <span>Didática</span>
                            </div>
                            <div class="value-item">
                                <span class="value-icon">🔍</span>
                                <span>Transparência</span>
                            </div>
                            <div class="value-item">
                                <span class="value-icon">🎯</span>
                                <span>Orientação a Resultados</span>
                            </div>
                            <div class="value-item">
                                <span class="value-icon">👥</span>
                                <span>Foco no Cliente</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-differentials">
                    <h3>Nossos Diferenciais</h3>
                    <ul class="differentials-list">
                        <li>🧠 Conhecimento multidisciplinar</li>
                        <li>🔧 Aplicação prática das soluções</li>
                        <li>👤 Atendimento personalizado</li>
                        <li>🏠 Atendimento presencial e remoto</li>
                        <li>🤖 Uso estratégico de Inteligência Artificial</li>
                        <li>💰 Soluções acessíveis para PMEs</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Nossa Equipe -->
    <section class="team-section">
        <div class="container">
            <h2 class="section-title">LBP StartWeb</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="img/quem_somos.jpg" alt="Fundador LBP StartWeb">
                    </div>
                    <div class="member-info">
                        <h3>Consultoria Especializada em Soluções Digitais</h3>
                        <p class="member-role">Sou Luã, fundador da LBP StartWeb</p>
                        <p class="member-description">
                            LBP StartWeb — um projeto acadêmico com visão empreendedora, focado em oferecer soluções inteligentes nas áreas de gestão de processos, análise de dados, experiência do cliente e tecnologia digital.
Apesar de ser um projeto individual, atuo com uma abordagem colaborativa e multidisciplinar, integrando conhecimento técnico e estratégico para desenvolver propostas eficazes e personalizadas. Meu objetivo é conectar ideias ao mundo digital com eficiência, inovação e propósito.

Se quiser, posso te ajudar a criar também uma versão para apresentação em slides, perfil de LinkedIn, ou até um pitch de apresentação. Quer seguir por esse caminho?

                        </p>
                        <div class="member-skills">
                            <span class="skill">Gestão de Processos</span>
                            <span class="skill">Análise de Dados</span>
                            <span class="skill">CX - Customer Experience</span>
                            <span class="skill">Ferramentas Digitais</span>
                            <span class="skill">Automação</span>
                            <span class="skill">Planejamento Estratégico</span>
                            <span class="skill">Design de Soluções Digitais</span>
                            <span class="skill">Segurança da Informação</span>
                            <span class="skill">Marketing Digital & SEO</span>
                            <span class="skill">UX Research & Design Thinking</span>
                            <span class="skill">Testes e Validação de Soluções</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nossa Metodologia -->
    <section class="methodology-section">
        <div class="container">
            <h2 class="section-title">Nossa Metodologia</h2>
            <div class="methodology-steps">
                <?php
                $methodology_steps = [
                    [
                        'number' => '01',
                        'title' => 'Diagnóstico',
                        'description' => 'Analisamos a situação atual do seu negócio, identificando pontos fortes e oportunidades de melhoria.'
                    ],
                    [
                        'number' => '02',
                        'title' => 'Planejamento',
                        'description' => 'Desenvolvemos um plano estratégico personalizado com objetivos claros e cronograma detalhado.'
                    ],
                    [
                        'number' => '03',
                        'title' => 'Implementação',
                        'description' => 'Executamos as soluções de forma gradual e controlada, garantindo o mínimo de impacto nas operações.'
                    ],
                    [
                        'number' => '04',
                        'title' => 'Acompanhamento',
                        'description' => 'Monitoramos os resultados e oferecemos suporte contínuo para garantir o sucesso das implementações.'
                    ]
                ];

                foreach ($methodology_steps as $step): ?>
                    <div class="methodology-step">
                        <div class="step-number"><?php echo $step['number']; ?></div>
                        <div class="step-content">
                            <h3><?php echo $step['title']; ?></h3>
                            <p><?php echo $step['description']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Nossos Diferenciais -->
    <section class="differentials-section">
        <div class="container">
            <h2 class="section-title">Nossos Diferenciais</h2>
            <div class="differentials-grid">
                <?php
                $differentials = [
                    [
                        'icon' => '🧠',
                        'title' => 'Conhecimento Multidisciplinar',
                        'description' => 'Combinamos expertise em gestão, tecnologia e experiência do cliente para soluções completas.'
                    ],
                    [
                        'icon' => '🔧',
                        'title' => 'Aplicação Prática',
                        'description' => 'Focamos em soluções implementáveis que geram resultados reais no dia a dia do seu negócio.'
                    ],
                    [
                        'icon' => '👤',
                        'title' => 'Atendimento Personalizado',
                        'description' => 'Cada cliente recebe atenção dedicada e soluções adaptadas às suas necessidades específicas.'
                    ],
                    [
                        'icon' => '🏠',
                        'title' => 'Flexibilidade de Atendimento',
                        'description' => 'Oferecemos atendimento presencial, remoto ou híbrido, conforme sua preferência.'
                    ],
                    [
                        'icon' => '🤖',
                        'title' => 'Inteligência Artificial',
                        'description' => 'Utilizamos IA de forma estratégica para potencializar resultados e eficiência.'
                    ],
                    [
                        'icon' => '💰',
                        'title' => 'Soluções Acessíveis',
                        'description' => 'Democratizamos o acesso à consultoria de qualidade com preços justos para PMEs.'
                    ]
                ];

                foreach ($differentials as $differential): ?>
                    <div class="differential-card">
                        <div class="differential-icon"><?php echo $differential['icon']; ?></div>
                        <h3><?php echo $differential['title']; ?></h3>
                        <p><?php echo $differential['description']; ?></p>
                    </div>
                <?php endforeach; ?>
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
