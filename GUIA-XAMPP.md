# 🚀 Guia Completo XAMPP - LBP StartWeb

## 📋 Passo a Passo Rápido:

### 1. **Baixar e Instalar XAMPP**
- Acesse: https://www.apachefriends.org/pt_br/download.html
- Baixe a versão mais recente para Windows
- Instale em `C:\xampp` (pasta padrão)

### 2. **Iniciar Serviços XAMPP**
- Abra o **XAMPP Control Panel**
- Clique em **Start** para:
  - ✅ **Apache** (servidor web)
  - ✅ **MySQL** (banco de dados)

### 3. **Copiar o Projeto**
```
Copiar pasta do projeto para: C:\xampp\htdocs\lbp-startweb
```

### 4. **Configurar o Sistema**
Acesse no navegador: http://localhost/lbp-startweb/setup-xampp.php

Isso vai:
- ✅ Criar o banco `lbp_startweb`
- ✅ Criar todas as tabelas
- ✅ Inserir dados de exemplo
- ✅ Configurar tudo automaticamente

### 5. **Acessar o Sistema**

| Funcionalidade | URL | Descrição |
|---|---|---|
| 🏠 **Site Principal** | http://localhost/lbp-startweb/ | Homepage do site |
| 📝 **Formulário** | http://localhost/lbp-startweb/contato.php | Página de contato |
| 👨‍💼 **Admin** | http://localhost/lbp-startweb/admin.php | Painel administrativo |
| 🗄️ **phpMyAdmin** | http://localhost/phpmyadmin | Gerenciar banco de dados |

### 6. **Credenciais do Admin**
```
Usuário: admin
Senha: admin123
```

## 🔧 Troubleshooting

### Apache não inicia:
- Verifique se a porta 80 não está ocupada
- Tente mudar para porta 8080 no XAMPP

### MySQL não inicia:
- Verifique se a porta 3306 não está ocupada
- Reinicie o XAMPP como administrador

### Erro de permissão:
- Execute o XAMPP como administrador
- Verifique permissões da pasta htdocs

## 📞 Funcionalidades Testáveis:

1. **Formulário de Contato**: Preencha e envie
2. **Dashboard Admin**: Veja estatísticas
3. **Filtros**: Teste busca por status/data
4. **Exportação**: Baixe dados em CSV
5. **phpMyAdmin**: Veja dados no banco

## 🎯 O que Funciona:

- ✅ Captura de contatos via formulário
- ✅ Dashboard com estatísticas em tempo real
- ✅ Sistema de filtros avançados
- ✅ Exportação de dados
- ✅ Logs de email (simulados)
- ✅ Interface administrativa completa

## 🛠️ Próximos Passos:

1. **Testar todas as funcionalidades**
2. **Personalizar design se necessário**
3. **Configurar email real para produção**
4. **Fazer backup do banco de dados**
5. **Documentar personalizações**

---
*Sistema testado e configurado para XAMPP* ✅
