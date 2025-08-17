# Instruções de Configuração do Banco de Dados - LBP StartWeb

## 🗄️ Configuração do MySQL/MariaDB

### 1. Instalar Servidor de Banco de Dados

**XAMPP (Recomendado para desenvolvimento local):**
- Baixe e instale o XAMPP: https://www.apachefriends.org/
- Inicie o Apache e MySQL no painel de controle do XAMPP

**MySQL Standalone:**
- Baixe e instale o MySQL: https://dev.mysql.com/downloads/
- Configure um usuário e senha durante a instalação

### 2. Configurar Credenciais

Edite o arquivo `config.php` e ajuste as configurações:

```php
// Configurações de banco de dados
define('DB_HOST', 'localhost');           // Endereço do servidor
define('DB_NAME', 'lbp_startweb');       // Nome do banco de dados
define('DB_USER', 'root');               // Usuário do MySQL
define('DB_PASS', '');                   // Senha do MySQL (vazio no XAMPP)
```

### 3. Executar Setup do Banco

1. Acesse o terminal/prompt de comando
2. Navegue até a pasta do projeto
3. Execute o setup:

```bash
# Via navegador (recomendado)
http://localhost/lbp-startweb/setup-database.php

# Ou via linha de comando
php setup-database.php
```

### 4. Verificar Instalação

O script criará automaticamente:
- ✅ Banco de dados `lbp_startweb`
- ✅ Tabela `contacts` (dados dos contatos)
- ✅ Tabela `client_info` (informações adicionais)
- ✅ Tabela `services` (serviços oferecidos)
- ✅ Tabela `contact_services` (relação contato-serviço)
- ✅ Tabela `email_logs` (logs de emails enviados)

## 📊 Estrutura das Tabelas

### Tabela `contacts`
Armazena os dados principais dos contatos do formulário:
- ID, nome, email, telefone, empresa, cargo
- Mensagem, desafio, orçamento, prazo
- Status, prioridade, datas, IP do visitante

### Tabela `client_info`
Informações complementares sobre o cliente:
- Tamanho da empresa, setor, faturamento
- Ferramentas atuais, desafios, objetivos
- Como nos encontrou, observações

### Tabela `services`
Catálogo de serviços oferecidos:
- Código, nome, descrição, categoria
- Preço base, status ativo

### Tabela `contact_services`
Relaciona contatos com serviços de interesse:
- ID do contato, código do serviço
- Nível de interesse

### Tabela `email_logs`
Registra todos os emails enviados:
- Tipo de email, destinatário, assunto
- Status de envio, data, erros

## 🔐 Painel Administrativo

### Acessar o Admin
1. Acesse: `http://localhost/lbp-startweb/admin.php`
2. Senha padrão: `admin123`
3. **⚠️ IMPORTANTE: Altere a senha em produção!**

### Funcionalidades do Admin
- 📊 Dashboard com estatísticas
- 📋 Lista de contatos com filtros
- 🔍 Visualização detalhada de cada contato
- ✏️ Atualização de status e observações
- 📥 Exportação para CSV
- 📧 Histórico de emails enviados

## 🚀 Para Produção

### 1. Configurações de Segurança
```php
// No config.php, altere para:
define('ENVIRONMENT', 'production');
```

### 2. Alterar Senhas
```php
// No admin.php, linha ~8, altere:
$admin_password = 'SuaSenhaSegura123!';
```

### 3. Configurar SMTP Real
```php
// No config.php:
define('SMTP_HOST', 'smtp.seuprovedor.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu@email.com');
define('SMTP_PASSWORD', 'suaSenha');
```

### 4. Configurar Email de Contato
```php
// No config.php:
define('CONTACT_EMAIL', 'contato@lbpstartweb.com.br');
```

### 5. Permissões de Arquivo
```bash
# Dar permissão de escrita na pasta logs
chmod 755 logs/
chmod 644 logs/*.log
```

## 🔧 Manutenção

### Backup do Banco
```bash
mysqldump -u root -p lbp_startweb > backup_lbp_$(date +%Y%m%d).sql
```

### Monitoramento
- Logs de erro do PHP: `logs/`
- Logs de email: `email_logs` na tabela
- Estatísticas no painel admin

### Limpeza Periódica
- Emails antigos (email_logs)
- Contatos spam/inválidos
- Logs de sistema antigos

## ❓ Solução de Problemas

### Erro de Conexão
1. Verifique se MySQL está rodando
2. Confirme credenciais em config.php
3. Teste conexão: `mysql -u root -p`

### Formulário Não Salva
1. Verifique logs de erro PHP
2. Confirme estrutura das tabelas
3. Teste permissões de escrita

### Emails Não Enviados
1. Configure SMTP corretamente
2. Verifique logs na tabela email_logs
3. Teste função mail() do PHP

## 📞 Suporte

Em caso de problemas:
1. Verifique os logs de erro
2. Consulte a documentação do MySQL/PHP
3. Teste cada componente isoladamente

---

🎯 **Banco configurado e pronto para uso!**
Agora seu site LBP StartWeb tem um sistema completo de gestão de contatos e leads.
