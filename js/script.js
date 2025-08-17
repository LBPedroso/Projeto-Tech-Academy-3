// Aguarda o carregamento completo da página
document.addEventListener('DOMContentLoaded', function() {
    
    // Seleção de elementos do DOM
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const contactForm = document.getElementById('contactForm');
    const navLinks = document.querySelectorAll('.nav-menu a');

    // Função para alternar o menu mobile
    function toggleMobileMenu() {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
    }

    // Event listener para o botão hambúrguer
    hamburger.addEventListener('click', toggleMobileMenu);

    // Fecha o menu mobile quando um link é clicado
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        });
    });

    // Função para scroll suave para as seções
    function smoothScrollTo(target) {
        const targetElement = document.querySelector(target);
        if (targetElement) {
            const offsetTop = targetElement.offsetTop - 70; // Ajuste para o header fixo
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    }

    // Adiciona scroll suave apenas para links internos (âncoras)
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Verifica se é um link interno (âncora)
            if (href.startsWith('#')) {
                e.preventDefault();
                smoothScrollTo(href);
            }
            // Para links externos (outras páginas), deixa o comportamento padrão
        });
    });

    // Função para aplicar máscara de telefone
    function phoneMask(phone) {
        phone = phone.replace(/\D/g, ''); // Remove tudo que não é dígito
        phone = phone.replace(/^(\d{2})(\d)/g, '($1) $2'); // Coloca parênteses em volta dos dois primeiros dígitos
        phone = phone.replace(/(\d)(\d{4})$/, '$1-$2'); // Coloca hífen entre o quarto e o quinto dígitos
        return phone;
    }

    // Adiciona máscara no campo de telefone
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            e.target.value = phoneMask(e.target.value);
        });
    }

    // Função para validar telefone brasileiro
    function validatePhone(phone) {
        // Remove caracteres não numéricos
        const cleanPhone = phone.replace(/\D/g, '');
        // Verifica se tem 10 ou 11 dígitos (com ou sem 9 no celular)
        return cleanPhone.length >= 10 && cleanPhone.length <= 11;
    }

    // Função para validar o formulário
    function validateForm(formData) {
        const errors = [];

        // Validação do nome
        if (!formData.name.trim()) {
            errors.push('O nome é obrigatório');
        } else if (formData.name.trim().length < 2) {
            errors.push('O nome deve ter pelo menos 2 caracteres');
        }

        // Validação do telefone
        if (!formData.phone.trim()) {
            errors.push('O telefone é obrigatório');
        } else if (!validatePhone(formData.phone)) {
            errors.push('Por favor, insira um telefone válido (10 ou 11 dígitos)');
        }

        // Validação da mensagem
        if (!formData.message.trim()) {
            errors.push('A mensagem é obrigatória');
        } else if (formData.message.trim().length < 10) {
            errors.push('A mensagem deve ter pelo menos 10 caracteres');
        }

        return errors;
    }

    // Função para formatar telefone para WhatsApp
    function formatPhoneForWhatsApp(phone) {
        // Remove caracteres não numéricos
        const cleanPhone = phone.replace(/\D/g, '');
        
        // Adiciona código do país se não tiver
        if (cleanPhone.length === 10 || cleanPhone.length === 11) {
            return '55' + cleanPhone; // Código do Brasil
        }
        
        return cleanPhone;
    }

    // Função para enviar mensagem via WhatsApp
    function sendWhatsAppMessage(name, phone, message) {
        const whatsappPhone = formatPhoneForWhatsApp(phone);
        const whatsappMessage = `Olá! Meu nome é ${name}.\n\nMeu telefone: ${phone}\n\nMensagem: ${message}`;
        const encodedMessage = encodeURIComponent(whatsappMessage);
        
        // Número do WhatsApp da empresa (substitua pelo número real)
        const businessWhatsApp = '5511999999999';
        
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${businessWhatsApp}&text=${encodedMessage}`;
        
        // Abre o WhatsApp em nova aba
        window.open(whatsappUrl, '_blank');
    }

    // Função para mostrar mensagem de sucesso
    function showSuccessMessage() {
        const successMessage = document.createElement('div');
        successMessage.className = 'success-message';
        successMessage.innerHTML = `
            <div style="
                background: #28a745;
                color: white;
                padding: 15px;
                border-radius: 5px;
                margin: 10px 0;
                text-align: center;
                font-weight: bold;
            ">
                ✅ Redirecionando para o WhatsApp...
            </div>
        `;
        
        contactForm.insertBefore(successMessage, contactForm.firstChild);
        
        // Remove a mensagem após 3 segundos
        setTimeout(() => {
            successMessage.remove();
        }, 3000);
    }

    // Função para mostrar mensagens de erro
    function showErrorMessages(errors) {
        // Remove mensagens de erro anteriores
        const existingErrors = document.querySelectorAll('.error-message');
        existingErrors.forEach(error => error.remove());

        errors.forEach(error => {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.innerHTML = `
                <div style="
                    background: #dc3545;
                    color: white;
                    padding: 10px;
                    border-radius: 5px;
                    margin: 5px 0;
                    text-align: center;
                    font-size: 14px;
                ">
                    ❌ ${error}
                </div>
            `;
            contactForm.insertBefore(errorDiv, contactForm.firstChild);
        });

        // Remove as mensagens após 5 segundos
        setTimeout(() => {
            const errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(message => message.remove());
        }, 5000);
    }

    // Event listener para o formulário de contato
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Coleta os dados do formulário
        const formData = {
            name: document.getElementById('name').value,
            phone: document.getElementById('phone').value,
            message: document.getElementById('message').value
        };

        // Valida o formulário
        const errors = validateForm(formData);

        if (errors.length > 0) {
            showErrorMessages(errors);
            return;
        }

        // Mostra mensagem de sucesso e envia para WhatsApp
        const submitButton = contactForm.querySelector('.submit-btn');
        const originalText = submitButton.textContent;
        
        submitButton.textContent = 'Abrindo WhatsApp...';
        submitButton.disabled = true;

        showSuccessMessage();
        
        // Envia para WhatsApp após um pequeno delay
        setTimeout(() => {
            sendWhatsAppMessage(formData.name, formData.phone, formData.message);
            contactForm.reset(); // Limpa o formulário
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        }, 1000);
    });

    // Função para animar elementos quando entram na viewport
    function animateOnScroll() {
        const elements = document.querySelectorAll('.service-card, .portfolio-item');
        
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }

    // Inicializa a animação dos elementos
    function initAnimations() {
        const elements = document.querySelectorAll('.service-card, .portfolio-item');
        elements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });
    }

    // Chama a função de animação no scroll
    window.addEventListener('scroll', animateOnScroll);

    // Inicializa as animações quando a página carrega
    initAnimations();
    animateOnScroll();

    // Função para destacar o link ativo na navegação
    function highlightActiveSection() {
        const sections = document.querySelectorAll('section[id]');
        const navLinksList = document.querySelectorAll('.nav-menu a');
        
        let currentSection = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.offsetHeight;
            
            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                currentSection = section.getAttribute('id');
            }
        });
        
        navLinksList.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + currentSection) {
                link.classList.add('active');
            }
        });
    }

    // Adiciona evento de scroll para destacar seção ativa
    window.addEventListener('scroll', highlightActiveSection);

    // Função para criar um efeito de digitação no slogan
    function typeWriter() {
        const slogan = document.querySelector('.slogan');
        const text = slogan.textContent;
        slogan.textContent = '';
        
        let i = 0;
        const timer = setInterval(() => {
            if (i < text.length) {
                slogan.textContent += text.charAt(i);
                i++;
            } else {
                clearInterval(timer);
            }
        }, 50);
    }

    // Inicia o efeito de digitação após um pequeno delay
    setTimeout(typeWriter, 1000);

    // Função para criar efeito parallax suave no hero
    function parallaxEffect() {
        const hero = document.querySelector('.hero');
        const scrolled = window.pageYOffset;
        const parallaxSpeed = 0.5;
        
        hero.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
    }

    // Adiciona o efeito parallax no scroll
    window.addEventListener('scroll', parallaxEffect);

    // Adiciona interação nas skills da equipe
    const skills = document.querySelectorAll('.team-section .skill');
    skills.forEach(skill => {
        skill.style.cursor = 'pointer';
        skill.addEventListener('click', function() {
            skill.classList.toggle('active-skill');
            if (skill.classList.contains('active-skill')) {
                skill.title = 'Você selecionou esta habilidade!';
            } else {
                skill.title = '';
            }
        });
    });

    // Console log para debugging
    console.log('LBP StartWeb - Site carregado com sucesso!');
    console.log('Funcionalidades ativas:');
    console.log('- Menu responsivo');
    console.log('- Formulário de contato com validação');
    console.log('- Scroll suave');
    console.log('- Animações on scroll');
    console.log('- Efeito parallax');
    console.log('- Destacar seção ativa');
});
