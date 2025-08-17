<?php
require_once 'config.php';

// Definir variáveis específicas da página
$page_title = 'Serviços';
$page_description = 'Conheça nossos serviços de consultoria estratégica: processos, análise de dados, experiência do cliente e ferramentas digitais.';

// Incluir cabeçalho
include 'includes/header.php';
?>

    <!-- Hero da Página Serviços -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <h1>Nossos Serviços</h1>
                <p>Soluções personalizadas para transformar desafios em oportunidades de crescimento para seu negócio.</p>
            </div>
        </div>
    </section>

 <!-- Seção de Serviços -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title">Nossos Serviços</h2>
            <div class="services-grid">
                <?php
                $services = [
                    [
                        'icon' => '📊',
                        'title' => 'Consultoria em Processos e Planilhas',
                        'description' => 'Otimizamos seus processos internos e criamos planilhas inteligentes para melhorar a eficiência operacional do seu negócio.'
                    ],
                    [
                        'icon' => '📈',
                        'title' => 'Análise de Dados',
                        'description' => 'Transformamos seus dados em insights valiosos para tomada de decisões estratégicas e crescimento sustentável.'
                    ],
                    [
                        'icon' => '😊',
                        'title' => 'Otimização da Experiência do Cliente',
                        'description' => 'Melhoramos a jornada do seu cliente através de análises e implementação de melhorias nos pontos de contato.'
                    ],
                    [
                        'icon' => '🎓',
                        'title' => 'Treinamentos e Workshops',
                        'description' => 'Capacitamos sua equipe com conhecimentos práticos em ferramentas digitais e metodologias de trabalho eficientes.'
                    ],
                    [
                        'icon' => '⚙️',
                        'title' => 'Implementação de Ferramentas Digitais',
                        'description' => 'Selecionamos e implementamos as melhores ferramentas tecnológicas para automatizar e otimizar seus processos.'
                    ],
                    [
                        'icon' => '🌐',
                        'title' => 'Desenvolvimento de Sites',
                        'description' => 'Criamos sites modernos e responsivos para fortalecer sua presença digital e atrair mais clientes.'
                    ]
                ];

                foreach ($services as $service): ?>
                    <div class="service-card">
                        <div class="service-icon"><?php echo $service['icon']; ?></div>
                        <h3><?php echo $service['title']; ?></h3>
                        <p><?php echo $service['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Processo de Trabalho -->
    <section class="work-process">
        <div class="container">
            <h2 class="section-title">Como Trabalhamos</h2>
            <div class="process-steps">
                <?php
                $process_steps = [
                    [
                        'step' => '1',
                        'title' => 'Diagnóstico Inicial',
                        'description' => 'Conversamos para entender suas necessidades, desafios e objetivos.',
                        'duration' => '30 min - Gratuito'
                    ],
                    [
                        'step' => '2',
                        'title' => 'Proposta Personalizada',
                        'description' => 'Desenvolvemos uma proposta detalhada com escopo, cronograma e investimento.',
                        'duration' => '2-3 dias úteis'
                    ],
                    [
                        'step' => '3',
                        'title' => 'Execução do Projeto',
                        'description' => 'Implementamos as soluções com acompanhamento constante e comunicação transparente.',
                        'duration' => 'Conforme cronograma'
                    ],
                    [
                        'step' => '4',
                        'title' => 'Entrega e Suporte',
                        'description' => 'Finalizamos com treinamento da equipe e período de suporte incluso.',
                        'duration' => 'Suporte contínuo'
                    ]
                ];

                foreach ($process_steps as $step): ?>
                    <div class="process-step">
                        <div class="step-number"><?php echo $step['step']; ?></div>
                        <div class="step-content">
                            <h3><?php echo $step['title']; ?></h3>
                            <p><?php echo $step['description']; ?></p>
                            <span class="step-duration"><?php echo $step['duration']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- FAQ Serviços -->
    <section class="services-faq">
        <div class="container">
            <h2 class="section-title">Perguntas Frequentes sobre Nossos Serviços</h2>
            <div class="faq-grid">
                <?php
                $faqs = [
                    [
                        'question' => 'Vocês atendem empresas de qualquer porte?',
                        'answer' => 'Sim, atendemos desde profissionais autônomos até empresas de médio porte. Nossa metodologia se adapta ao tamanho e necessidades específicas de cada negócio.'
                    ],
                    [
                        'question' => 'É possível contratar apenas um serviço específico?',
                        'answer' => 'Claro! Você pode contratar serviços isolados ou combinar múltiplos serviços conforme suas necessidades e orçamento disponível.'
                    ],
                    [
                        'question' => 'O atendimento é presencial ou remoto?',
                        'answer' => 'Oferecemos ambas as modalidades. A maioria dos nossos serviços pode ser realizada 100% remotamente, mas também atendemos presencialmente quando necessário.'
                    ],
                    [
                        'question' => 'Qual o prazo médio de entrega dos projetos?',
                        'answer' => 'Varia conforme a complexidade. Projetos simples: 1-2 semanas. Projetos médios: 1-2 meses. Projetos complexos: 3+ meses. Sempre definimos prazos realistas no início.'
                    ],
                    [
                        'question' => 'Oferecem garantia nos serviços?',
                        'answer' => 'Sim! Todos os nossos projetos incluem período de suporte e ajustes. Também oferecemos revisões gratuitas em caso de não conformidade com o acordado.'
                    ],
                    [
                        'question' => 'Como são definidos os preços?',
                        'answer' => 'Os preços são personalizados conforme escopo, complexidade e prazo. Oferecemos orçamentos transparentes sem custos ocultos.'
                    ]
                ];

                foreach ($faqs as $faq): ?>
                    <div class="faq-item">
                        <h3><?php echo $faq['question']; ?></h3>
                        <p><?php echo $faq['answer']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Vamos Conversar?</h2>
                <p>Não perca mais tempo com processos ineficientes. Agende seu diagnóstico gratuito agora mesmo.</p>
                <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>?text=Olá! Gostaria de agendar meu diagnóstico gratuito na LBP START WEB." target="_blank" class="cta-button">
                    <span class="whatsapp-icon"><?php include 'img/whatsapp-icon.svg'; ?></span>
                    Agendar Diagnóstico Gratuito
                </a>
                <a href="diagnostico.php" class="cta-button primary" style="margin-top:1rem;">
                    Agendar Diagnóstico pelo Site
                </a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
