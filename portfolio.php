<?php
require_once 'config.php';

// Definir variáveis específicas da página
$page_title = 'Portfolio';
$page_description = 'Conheça nossos cases de sucesso e projetos realizados. Veja como transformamos desafios em resultados para nossos clientes.';

// Incluir cabeçalho
include 'includes/header.php';
?>

    <!-- Hero da Página Portfolio -->
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <h1>Nossos Cases de Sucesso</h1>
                <p>Conheça alguns dos projetos que transformaram negócios e geraram resultados reais para nossos clientes.</p>
            </div>
        </div>
    </section>

    <!-- Filtros de Portfolio -->
    <section class="portfolio-filters">
        <div class="container">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">Todos os Cases</button>
                <button class="filter-btn" data-filter="processos">Processos</button>
                <button class="filter-btn" data-filter="dados">Análise de Dados</button>
                <button class="filter-btn" data-filter="experiencia">Experiência do Cliente</button>
                <button class="filter-btn" data-filter="ferramentas">Ferramentas Digitais</button>
                <button class="filter-btn" data-filter="sites">Desenvolvimento Web</button>
            </div>
        </div>
    </section>

    <!-- Cases Detalhados -->
    <section class="portfolio-cases">
        <div class="container">
            <?php
            $cases = [
                [
                    'id' => 1,
                    'title' => 'Otimização de Processos Operacionais',
                    'client' => 'Empresa de Serviços - 25 funcionários',
                    'category' => 'processos',
                    'image' => 'site1.jpg',
                    'challenge' => 'A empresa enfrentava problemas com retrabalhos, processos não padronizados e baixa produtividade da equipe.',
                    'solution' => 'Mapeamos todos os processos, criamos procedimentos padronizados e implementamos planilhas de controle automatizadas.',
                    'results' => [
                        '40% de redução no tempo de execução',
                        '60% menos retrabalhos',
                        'R$ 15.000/mês em economia operacional',
                        '95% de satisfação da equipe'
                    ],
                    'duration' => '6 semanas',
                    'testimonial' => 'A LBP StartWeb transformou nossa operação. Conseguimos organizar tudo e nossa equipe está muito mais produtiva.',
                    'testimonial_author' => 'João Silva, Diretor Operacional'
                ],
                [
                    'id' => 2,
                    'title' => 'Dashboard de Vendas e Performance',
                    'client' => 'Loja de Varejo Local',
                    'category' => 'dados',
                    'image' => 'site2.jpg',
                    'challenge' => 'Falta de controle sobre vendas, estoque e performance dos produtos. Decisões baseadas em intuição.',
                    'solution' => 'Criamos dashboards intuitivos com análises de vendas, controle de estoque e indicadores de performance.',
                    'results' => [
                        '25% de aumento nas vendas',
                        '30% de redução do estoque morto',
                        'ROI de 300% em 3 meses',
                        'Decisões baseadas em dados'
                    ],
                    'duration' => '4 semanas',
                    'testimonial' => 'Agora sabemos exatamente o que está vendendo e quando repor. Nosso faturamento aumentou significativamente.',
                    'testimonial_author' => 'Maria Santos, Proprietária'
                ],
                [
                    'id' => 3,
                    'title' => 'Sistema de Gestão para Autônomo',
                    'client' => 'Consultor Independente',
                    'category' => 'ferramentas',
                    'image' => 'site3.jpg',
                    'challenge' => 'Dificuldade para organizar clientes, projetos e finanças. Perda de oportunidades por falta de organização.',
                    'solution' => 'Implementamos um sistema completo de CRM, gestão de projetos e controle financeiro integrado.',
                    'results' => [
                        '50% mais clientes atendidos',
                        '100% de controle financeiro',
                        '35% de aumento na receita',
                        'Zero perda de oportunidades'
                    ],
                    'duration' => '3 semanas',
                    'testimonial' => 'Consegui organizar completamente meu negócio. Agora consigo atender mais clientes com muito mais qualidade.',
                    'testimonial_author' => 'Carlos Oliveira, Consultor'
                ],
                [
                    'id' => 4,
                    'title' => 'Workshop de Ferramentas Digitais',
                    'client' => 'Escritório de Contabilidade - 12 funcionários',
                    'category' => 'ferramentas',
                    'image' => 'site4.jpg',
                    'challenge' => 'Equipe resistente a mudanças e com baixo conhecimento em ferramentas digitais modernas.',
                    'solution' => 'Realizamos workshops práticos e implementamos gradualmente novas ferramentas com acompanhamento.',
                    'results' => [
                        '80% de adoção das ferramentas',
                        '45% de aumento na produtividade',
                        '90% de satisfação da equipe',
                        'Cultura digital estabelecida'
                    ],
                    'duration' => '8 semanas',
                    'testimonial' => 'O workshop foi fantástico. Nossa equipe abraçou as mudanças e agora somos muito mais eficientes.',
                    'testimonial_author' => 'Ana Costa, Sócia-Diretora'
                ],
                [
                    'id' => 5,
                    'title' => 'Melhoria da Experiência do Cliente',
                    'client' => 'Restaurante Familiar',
                    'category' => 'experiencia',
                    'image' => 'site5.jpg',
                    'challenge' => 'Reclamações frequentes, atendimento inconsistente e baixa fidelização de clientes.',
                    'solution' => 'Mapeamos a jornada do cliente, treinamos a equipe e implementamos sistema de feedback contínuo.',
                    'results' => [
                        '90% de satisfação dos clientes',
                        '60% de aumento na fidelização',
                        '20% de crescimento no faturamento',
                        '95% de avaliações positivas'
                    ],
                    'duration' => '5 semanas',
                    'testimonial' => 'Nossos clientes agora saem satisfeitos e recomendam o restaurante. A diferença é notável.',
                    'testimonial_author' => 'Roberto Lima, Proprietário'
                ],
                [
                    'id' => 6,
                    'title' => 'Site Institucional Completo',
                    'client' => 'Empresa de Consultoria',
                    'category' => 'sites',
                    'image' => 'site6.jpg',
                    'challenge' => 'Presença digital inexistente, dificuldade para atrair novos clientes online.',
                    'solution' => 'Desenvolvemos site moderno, responsivo, otimizado para SEO e integrado com redes sociais.',
                    'results' => [
                        '300% mais visitantes únicos',
                        '150% de aumento em leads',
                        'Posicionamento no Google',
                        '80% dos novos clientes via site'
                    ],
                    'duration' => '4 semanas',
                    'testimonial' => 'O site superou nossas expectativas. Agora recebemos contatos de clientes todos os dias.',
                    'testimonial_author' => 'Fernanda Ribeiro, Diretora Comercial'
                ]
            ];

            foreach ($cases as $case): ?>
                <div class="case-study" data-category="<?php echo $case['category']; ?>">
                    <div class="case-image">
                        <img src="img/<?php echo $case['image']; ?>" alt="<?php echo $case['title']; ?>">
                        <div class="case-overlay">
                            <button class="case-details-btn" onclick="openCaseModal(<?php echo $case['id']; ?>)">
                                Ver Detalhes
                            </button>
                        </div>
                    </div>
                    
                    <div class="case-content">
                        <div class="case-header">
                            <h3><?php echo $case['title']; ?></h3>
                            <p class="case-client"><?php echo $case['client']; ?></p>
                        </div>
                        
                        <div class="case-preview">
                            <div class="case-challenge">
                                <h4>Desafio:</h4>
                                <p><?php echo substr($case['challenge'], 0, 100) . '...'; ?></p>
                            </div>
                            
                            <div class="case-highlight-results">
                                <h4>Principais Resultados:</h4>
                                <ul>
                                    <?php foreach (array_slice($case['results'], 0, 2) as $result): ?>
                                        <li><?php echo $result; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="case-footer">
                            <span class="case-duration">Prazo: <?php echo $case['duration']; ?></span>
                            <button class="case-cta" onclick="openCaseModal(<?php echo $case['id']; ?>)">
                                Ver Case Completo
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Estatísticas de Resultados -->
    <section class="results-stats">
        <div class="container">
            <h2 class="section-title">Resultados que Falam por Si</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Projetos Concluídos</div>
                    <div class="stat-description">Com sucesso e satisfação do cliente</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Taxa de Satisfação</div>
                    <div class="stat-description">Clientes satisfeitos com os resultados</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">35%</div>
                    <div class="stat-label">Aumento Médio de Eficiência</div>
                    <div class="stat-description">Melhoria na produtividade</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">6 meses</div>
                    <div class="stat-label">ROI Médio</div>
                    <div class="stat-description">Retorno do investimento</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Depoimentos -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">O que Nossos Clientes Dizem</h2>
            <div class="testimonials-grid">
                <?php
                $testimonials = [
                    [
                        'text' => 'A LBP StartWeb transformou completamente nossa operação. Conseguimos reduzir custos e aumentar a produtividade da equipe de forma impressionante.',
                        'author' => 'João Silva',
                        'position' => 'Diretor Operacional',
                        'company' => 'Empresa de Serviços'
                    ],
                    [
                        'text' => 'O dashboard de vendas mudou nossa forma de tomar decisões. Agora temos dados reais para basear nossas estratégias.',
                        'author' => 'Maria Santos',
                        'position' => 'Proprietária',
                        'company' => 'Loja de Varejo'
                    ],
                    [
                        'text' => 'Profissionais extremamente competentes. Entregaram exatamente o que prometeram, no prazo e com qualidade excepcional.',
                        'author' => 'Carlos Oliveira',
                        'position' => 'Consultor Independente',
                        'company' => ''
                    ]
                ];

                foreach ($testimonials as $testimonial): ?>
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"<?php echo $testimonial['text']; ?>"</p>
                        </div>
                        <div class="testimonial-author">
                            <strong><?php echo $testimonial['author']; ?></strong>
                            <span><?php echo $testimonial['position']; ?></span>
                            <?php if (!empty($testimonial['company'])): ?>
                                <span><?php echo $testimonial['company']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="portfolio-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Seu Negócio Pode Ser o Próximo Case de Sucesso</h2>
                <p>Agende uma conversa gratuita e descubra como podemos transformar seus desafios em resultados.</p>
                <div class="cta-buttons">
                    <a href="contato.php" class="cta-button primary">Agendar Diagnóstico Gratuito</a>
                    <a href="servicos.php" class="cta-button secondary">Ver Nossos Serviços</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal para Cases Detalhados -->
    <div id="caseModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCaseModal()">&times;</span>
            <div id="modalContent">
                <!-- Conteúdo será carregado via JavaScript -->
            </div>
        </div>
    </div>

    <script>
        // JavaScript para filtros de portfolio
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const cases = document.querySelectorAll('.case-study');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');

                    cases.forEach(caseItem => {
                        if (filter === 'all' || caseItem.getAttribute('data-category') === filter) {
                            caseItem.style.display = 'block';
                        } else {
                            caseItem.style.display = 'none';
                        }
                    });
                });
            });
        });

        // JavaScript para modal de cases
        function openCaseModal(caseId) {
            const cases = <?php echo json_encode($cases); ?>;
            const caseData = cases.find(c => c.id === caseId);
            
            if (caseData) {
                const modalContent = `
                    <div class="modal-case">
                        <div class="modal-case-header">
                            <h2>${caseData.title}</h2>
                            <p class="modal-client">${caseData.client}</p>
                        </div>
                        
                        <div class="modal-case-body">
                            <div class="modal-section">
                                <h3>Desafio</h3>
                                <p>${caseData.challenge}</p>
                            </div>
                            
                            <div class="modal-section">
                                <h3>Solução Implementada</h3>
                                <p>${caseData.solution}</p>
                            </div>
                            
                            <div class="modal-section">
                                <h3>Resultados Alcançados</h3>
                                <ul>
                                    ${caseData.results.map(result => `<li>${result}</li>`).join('')}
                                </ul>
                            </div>
                            
                            <div class="modal-section">
                                <h3>Depoimento do Cliente</h3>
                                <blockquote>
                                    "${caseData.testimonial}"
                                    <cite>- ${caseData.testimonial_author}</cite>
                                </blockquote>
                            </div>
                            
                            <div class="modal-footer">
                                <p><strong>Prazo de Execução:</strong> ${caseData.duration}</p>
                                <a href="contato.php" class="modal-cta">Solicitar Projeto Similar</a>
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('modalContent').innerHTML = modalContent;
                document.getElementById('caseModal').style.display = 'block';
            }
        }

        function closeCaseModal() {
            document.getElementById('caseModal').style.display = 'none';
        }

        // Fechar modal clicando fora
        window.onclick = function(event) {
            const modal = document.getElementById('caseModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>

<?php include 'includes/footer.php'; ?>
