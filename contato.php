<?php
require_once 'config.php';
// require_once 'includes/email-handler.php';
require_once 'includes/contact-manager.php';

// Definir variáveis específicas da página
$page_title = 'Contato';
$page_description = 'Entre em contato com a LBP StartWeb. Solicite seu diagnóstico gratuito e transforme seu negócio.';

// Variáveis para mensagens
$success_message = '';
$error_message = '';

// Processar formulário se enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validar e sanitizar dados
    $name = sanitize_input($_POST['name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $service = sanitize_input($_POST['service'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validações básicas
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Nome é obrigatório';
    }
    
    if (empty($phone)) {
        $errors[] = 'Telefone é obrigatório';
    }
    
    if (empty($message)) {
        $errors[] = 'Mensagem é obrigatória';
    }
    if (!empty($email) && !validate_email($email)) {
        $errors[] = 'E-mail inválido';
    }
    
    // Verificar duplicatas (opcional - pode ser removido se quiser permitir contatos duplicados)
    if (empty($errors)) {
        try {
            $contactManager = new ContactManager();
            
            // Verificar se já existe contato com mesmo email ou telefone
            if (!empty($email) && $contactManager->emailExists($email)) {
                $errors[] = 'Já existe um contato cadastrado com este email. Em breve entraremos em contato!';
            }
            
            if ($contactManager->phoneExists($phone)) {
                $errors[] = 'Já existe um contato cadastrado com este telefone. Em breve entraremos em contato!';
            }
        } catch (Exception $e) {
            error_log("Erro ao verificar duplicatas: " . $e->getMessage());
            // Continuar sem verificação de duplicatas em caso de erro
        }
    }
    
    if (empty($errors)) {
        // Preparar dados para salvamento
        $formData = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'service' => $service,
            'message' => $message
        ];
        try {
            $contactManager = new ContactManager();
            $contactId = $contactManager->saveContact($formData);
            $success_message = "Obrigado pelo seu contato! Recebemos sua mensagem e entraremos em contato em breve. Seu protocolo é #" . str_pad($contactId, 6, '0', STR_PAD_LEFT);
            // Limpar os campos após sucesso
            $name = $phone = $email = $service = $message = '';
        } catch (Exception $e) {
            error_log("Erro no processo de contato: " . $e->getMessage());
            echo '<div style="color:red;font-weight:bold;">ERRO DETALHADO: ' . htmlspecialchars($e->getMessage()) . '</div>';
            exit;
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}

// Incluir cabeçalho
include 'includes/header.php';
?>



        <!-- CTA Inicial -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Vamos Conversar?</h2>
                <p>Não perca mais tempo com processos ineficientes. Agende seu diagnóstico gratuito agora mesmo.</p>
                <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>?text=Olá! Gostaria de agendar meu diagnóstico gratuito na LBP START WEB." target="_blank" class="cta-button">
                    <span class="whatsapp-icon"><?php include 'img/whatsapp-icon.svg'; ?></span>
                    Agendar Diagnóstico Gratuito
                </a>
            </div>
        </div>
    </section>

    <!-- Opções de Contato -->
    <section class="contact-options">
        <div class="container">
            <h2 class="section-title">Como Podemos Ajudar?</h2>
            <div class="options-grid">
                <div class="option-card">
                    <div class="option-icon">📅</div>
                    <h3>Diagnóstico Gratuito</h3>
                    <p>Conversa de 30 minutos para entender sua situação atual e identificar oportunidades de melhoria.</p>
                    <ul>
                        <li>✓ Análise da situação atual</li>
                        <li>✓ Identificação de oportunidades</li>
                        <li>✓ Sugestões iniciais</li>
                        <li>✓ Sem compromisso</li>
                    </ul>
                    <a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>?text=Olá! Gostaria de agendar meu diagnóstico gratuito na LBP START WEB." target="_blank" class="option-button whatsapp">Agendar Agora</a>
                </div>
                
                <div class="option-card">
                    <div class="option-icon">💼</div>
                    <h3>Consultoria Personalizada</h3>
                    <p>Proposta detalhada baseada nas suas necessidades específicas e objetivos de negócio.</p>
                    <ul>
                        <li>✓ Proposta personalizada</li>
                        <li>✓ Cronograma detalhado</li>
                        <li>✓ Investimento transparente</li>
                        <li>✓ Suporte incluso</li>
                    </ul>
                    <a href="diagnostico.php" class="option-button primary">Solicitar Proposta</a>
                </div>
            </div>
        </div>
    </section>



       <!-- Redes Sociais -->
    <section class="social-section">
        <div class="container">
            <h2 class="section-title">Nos Acompanhe nas Redes Sociais</h2>
            <div class="social-cards-grid">
                <a href="https://instagram.com" target="_blank" class="social-card instagram">
                    <div class="social-card-icon">
                        <?php include 'img/instagram-icon.svg'; ?>
                    </div>
                    <div class="social-card-content">
                        <span class="social-card-title">Instagram</span>
                        <span class="social-card-desc">Dicas e conteúdos exclusivos</span>
                    </div>
                </a>
                <a href="https://facebook.com" target="_blank" class="social-card facebook">
                    <div class="social-card-icon">
                        <?php include 'img/facebook-icon.svg'; ?>
                    </div>
                    <div class="social-card-content">
                        <span class="social-card-title">Facebook</span>
                        <span class="social-card-desc">Conteúdo e interação</span>
                    </div>
                </a>
                <a href="https://linkedin.com" target="_blank" class="social-card linkedin">
                    <div class="social-card-icon">
                        <?php include 'img/linkedin-icon.svg'; ?>
                    </div>
                    <div class="social-card-content">
                        <span class="social-card-title">LinkedIn</span>
                        <span class="social-card-desc">Networking profissional</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="section-title">Perguntas Frequentes</h2>
            <div class="faq-grid">
                <?php
                $faqs = [
                    [
                        'question' => 'Como funciona o diagnóstico gratuito?',
                        'answer' => 'É uma conversa de 30 minutos onde analisamos sua situação atual, identificamos oportunidades de melhoria e apresentamos possíveis soluções, sem compromisso.'
                    ],
                    [
                        'question' => 'Vocês atendem empresas de qualquer segmento?',
                        'answer' => 'Sim! Nossa metodologia se adapta a diferentes segmentos. Já atendemos desde profissionais autônomos até empresas de 50+ funcionários.'
                    ],
                    [
                        'question' => 'O atendimento é presencial ou remoto?',
                        'answer' => 'Oferecemos ambas as modalidades. O atendimento pode ser 100% remoto, presencial ou híbrido, conforme sua preferência e necessidade.'
                    ],
                    [
                        'question' => 'Qual o prazo médio dos projetos?',
                        'answer' => 'Varia conforme a complexidade. Projetos simples: 1-2 semanas. Projetos médios: 1-2 meses. Projetos complexos: 3+ meses.'
                    ],
                    [
                        'question' => 'Oferecem suporte pós-implementação?',
                        'answer' => 'Sim! Todos os projetos incluem período de suporte para dúvidas e ajustes. Também oferecemos contratos de suporte contínuo.'
                    ],
                    [
                        'question' => 'Como são definidos os preços?',
                        'answer' => 'Os preços são personalizados conforme escopo, complexidade e prazo. Oferecemos opções por projeto fechado ou por hora de consultoria.'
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

<?php include 'includes/footer.php'; ?>
