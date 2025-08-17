

# LBP StartWeb - Sistema de Contato PHP/MySQL (Projeto Acadêmico)

Este projeto foi desenvolvido para fins acadêmicos, atendendo à rubrica de sistemas PHP orientados a objetos, com banco de dados MySQL, padrão MVC simplificado e uso de Composer.

## 🎯 Resumo e Requisitos Atendidos

- PHP orientado a objetos (classes ContactManager, Database)
- Banco de dados MySQL relacional, com DER e múltiplas tabelas
- Estrutura modular e separação de responsabilidades (MVC simplificado)
- Uso de Composer e biblioteca externa (PHPMailer)
- Formulário de contato e diagnóstico funcional, salvando no banco
- Tratamento de erros e mensagens amigáveis ao usuário
- Chave estrangeira, ENUM e pelo menos 3 tabelas no banco
- Pronto para publicação em repositório público

## 🚀 Como Usar

1. Importe o arquivo `criar-banco-completo.sql` no phpMyAdmin para criar o banco e as tabelas.
2. Configure o arquivo `config.php` com os dados do seu banco de dados e e-mail.
3. Execute `composer install` para instalar as dependências.
4. Acesse `diagnostico.php` para testar o formulário de diagnóstico (salva no banco e exibe mensagem de sucesso).
5. Acesse `contato.php` para testar o formulário de contato tradicional.

## 📝 Funcionalidades

- Cadastro de contatos e diagnósticos via formulário
- Armazenamento seguro no banco de dados
- Mensagens de sucesso e tratamento de erros
- Estrutura pronta para CRUD completo e painel admin
- Código comentado e fácil de adaptar

## 📚 Estrutura do Projeto

```
lbp-startweb/
├── config.php                 # Configurações gerais
├── diagnostico.php            # Formulário de diagnóstico (salva no banco)
├── contato.php                # Formulário de contato
├── includes/
│   ├── database.php           # Classe de conexão PDO
│   ├── contact-manager.php    # Lógica de salvamento
│   └── ...
├── css/                       # Estilos
├── js/                        # Scripts
├── img/                       # Imagens
├── criar-banco-completo.sql   # Script SQL do banco
└── ...
```

## 💡 Observações Importantes

- O formulário de diagnóstico salva todos os dados principais na tabela `contacts`.
- O sistema está pronto para ser expandido com CRUD, painel admin e integrações.
- O README foi revisado para facilitar a entrega acadêmica e a avaliação do professor.

---
Projeto pronto para entrega acadêmica! Qualquer dúvida, consulte o código ou entre em contato.

### 📁 Estrutura do Projeto

```
lbp-startweb/
├── config.php                 # Configurações gerais
├── setup-database.php         # Script de criação do banco
├── admin.php                  # Painel administrativo
├── api.php                    # API para AJAX/admin
├── index.php                  # Página inicial
├── sobre.php                  # Página sobre
├── servicos.php               # Página de serviços
├── portfolio.php              # Página de cases
├── contato.php                # Página de contato com formulário
├── 404.php                    # Página de erro personalizada
├── .htaccess                  # Configurações do Apache
├── SETUP-DATABASE.md          # Instruções de configuração do banco
├── includes/
│   ├── header.php             # Cabeçalho reutilizável
│   ├── footer.php             # Rodapé reutilizável
│   ├── database.php           # Classe de conexão com banco
│   ├── contact-manager.php    # Gestão de contatos e leads
│   └── email-handler.php      # Sistema de emails
├── css/
│   └── style.css              # Estilos mantidos
├── js/
│   └── script.js              # Scripts mantidos
├── img/                       # Imagens do site
└── logs/                      # Logs do sistema
```

### 🔧 Configuração Rápida

1. **Banco de Dados**:
   ```bash
   # Execute o setup (uma vez apenas)
   http://localhost/lbp-startweb/setup-database.php
   ```

2. **Configurações**:
   ```php
   // Edite config.php com suas credenciais
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'lbp_startweb');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('CONTACT_EMAIL', 'seu@email.com');
   ```

3. **Painel Admin**:
   ```
   http://localhost/lbp-startweb/admin.php
   Senha padrão: admin123
   ```

### 🗄️ Banco de Dados

O sistema cria automaticamente 5 tabelas:
- **contacts**: Dados principais dos contatos
- **client_info**: Informações detalhadas dos clientes  
- **services**: Catálogo de serviços oferecidos
- **contact_services**: Relação contato-serviços
- **email_logs**: Histórico de emails enviados

### 📧 Sistema de Email

O formulário de contato possui:
- Validação de dados
- Templates HTML profissionais
- Email automático de confirmação
- Logs de envio
- Proteção contra spam

### 🛡️ Segurança

- Sanitização de todos os inputs
- Proteção de arquivos sensíveis
- Headers de segurança configurados
- Validação server-side

### 🌐 URLs Amigáveis

- `exemplo.com/` → Página inicial
- `exemplo.com/sobre` → Página sobre
- `exemplo.com/servicos` → Página de serviços
- `exemplo.com/portfolio` → Cases de sucesso
- `exemplo.com/contato` → Formulário de contato

### 💡 Funcionalidades do Sistema

#### 📝 Formulário de Contato
- Salva automaticamente no banco de dados
- Envia email para a empresa e confirmação para o cliente
- Detecta duplicatas de email/telefone
- Gera protocolo único para cada contato

#### 📊 Painel Administrativo
- Dashboard com estatísticas em tempo real
- Lista de contatos com filtros avançados
- Atualização de status (novo → em andamento → convertido)
- Sistema de notas para cada lead
- Exportação para CSV/Excel

#### 📧 Sistema de Email
- Templates HTML responsivos
- Logs de todos os emails enviados
- Confirmação automática para clientes
- Notificação de novos contatos

#### 📈 Relatórios e Analytics
- Taxa de conversão de leads
- Serviços mais procurados
- Estatísticas por período
- Origem dos contatos (IP, referrer)

### 💡 Próximos Passos Recomendados

1. **CRM Avançado**: Integração com ferramentas como RD Station
2. **Automação**: Sequência de emails automáticos
3. **Integração WhatsApp**: API do WhatsApp Business
4. **Dashboard Analytics**: Gráficos e métricas avançadas
5. **Sistema de Propostas**: Geração automática de orçamentos
6. **Integração Calendário**: Agendamento de reuniões online

### 📱 Responsividade

O site mantém total compatibilidade mobile e responsividade dos layouts originais.

### 🚀 Deploy

Para colocar o site no ar:

1. Faça upload dos arquivos para o servidor
2. Configure as permissões da pasta `logs/` (755)
3. Ajuste as configurações em `config.php`
4. Teste o formulário de contato

---

---

## 📞 Suporte e Contato

**LBP StartWeb** - Soluções Digitais Inteligentes
- 📧 Email: contato@lbpstartweb.com.br
- 📱 WhatsApp: (11) 99999-9999
- 🌐 Website: www.lbpstartweb.com.br

### 🔒 Segurança

Este sistema implementa:
- Sanitização completa de inputs
- Proteção contra SQL Injection
- Headers de segurança configurados
- Logs de auditoria para administração
- Sessões seguras com timeout automático

### 📄 Licença

Sistema desenvolvido exclusivamente para **LBP StartWeb**.
Todos os direitos reservados © 2024.

---

*Sistema de gestão de contatos com tecnologia PHP/MySQL - Versão 2.0*

> Site profissional em PHP com funcionalidades avançadas e foco na experiência do usuário.
- Formulário de contato com validação
- Menu hambúrguer para mobile
- Scroll suave entre seções

## Estrutura do Projeto
```
Site LBP StartWeb/
├── index.html          # Página principal
├── css/
│   └── style.css       # Estilos CSS
├── js/
│   └── script.js       # Funcionalidades JavaScript
├── img/
│   ├── site1.jpg       # Imagem do portfólio 1
│   ├── site2.jpg       # Imagem do portfólio 2
│   ├── site3.jpg       # Imagem do portfólio 3
│   ├── site4.jpg       # Imagem do portfólio 4
│   ├── site5.jpg       # Imagem do portfólio 5
│   └── site6.jpg       # Imagem do portfólio 6
└── README.md           # Documentação
```

## Seções do Site

### 1. Cabeçalho
- Logo "LBP StartWeb"
- Menu de navegação responsivo
- Cor de fundo azul (#005f99)

### 2. Seção Principal (Hero)
- Nome da empresa
- Slogan: "Impulsionando negócios locais com presença digital"
- Descrição dos serviços
- Botão call-to-action

### 3. Seção de Serviços
- Criação de sites institucionais
- Hospedagem e domínio
- Manutenção e suporte
- Integração com redes sociais e WhatsApp

### 4. Seção de Portfólio
- Galeria de 6 projetos
- Efeito hover com informações
- Imagens responsivas

### 5. Seção de Contato
- Formulário com validação:
  - Nome (obrigatório, mín. 2 caracteres)
  - Email (obrigatório, formato válido)
  - Mensagem (obrigatório, mín. 10 caracteres)
- Links para redes sociais:
  - Instagram
  - Facebook
  - WhatsApp

### 6. Rodapé
- Informações da empresa
- Links de navegação
- Direitos autorais

## Funcionalidades JavaScript

### Menu Responsivo
- Menu hambúrguer para dispositivos móveis
- Animação de abertura/fechamento
- Fechamento automático ao clicar em links

### Formulário de Contato
- Validação em tempo real
- Mensagens de erro personalizadas
- Simulação de envio com feedback
- Limpeza automática após envio

### Animações
- Scroll suave entre seções
- Animações de entrada dos elementos
- Efeito parallax no hero
- Destaque da seção ativa na navegação
- Efeito de digitação no slogan

## Tecnologias Utilizadas
- **HTML5**: Estrutura semântica
- **CSS3**: Estilos, animações e responsividade
- **JavaScript**: Interatividade e funcionalidades
- **SVG**: Imagens vetoriais para o portfólio

## Responsividade
O site é totalmente responsivo e funciona em:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (até 767px)

## Instalação e Uso
1. Baixe todos os arquivos
2. Mantenha a estrutura de pastas
3. Abra o arquivo `index.html` em um navegador
4. Ou utilize um servidor local para melhor experiência

## Personalização
Para personalizar o site:
1. Edite as cores no arquivo `css/style.css`
2. Substitua as imagens da pasta `img/`
3. Atualize o conteúdo no arquivo `index.html`
4. Modifique as funcionalidades no arquivo `js/script.js`

## Otimizações Aplicadas
- Código limpo e bem comentado
- Imagens otimizadas
- CSS minificado para produção
- JavaScript com performance otimizada
- SEO básico implementado

## Contato
Para dúvidas ou sugestões sobre o projeto:
- **Empresa**: LBP StartWeb
- **Slogan**: Impulsionando negócios locais com presença digital
- **Especialidade**: Desenvolvimento de sites e soluções digitais

---

© 2025 LBP StartWeb. Todos os direitos reservados.
