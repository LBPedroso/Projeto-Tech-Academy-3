<?php
/**
 * Setup especial para XAMPP
 * Execute este arquivo no navegador: http://localhost/lbp-startweb/setup-xampp.php
 */

// Usar configuração específica do XAMPP
require_once 'config-xampp.php';

echo "<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup XAMPP - LBP StartWeb</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { 
            color: #27ae60; 
            background: #d5f4e6; 
            padding: 10px; 
            border-radius: 5px; 
            margin: 10px 0;
        }
        .error { 
            color: #e74c3c; 
            background: #fadbd8; 
            padding: 10px; 
            border-radius: 5px; 
            margin: 10px 0;
        }
        .step {
            background: #ebf3fd;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #3498db;
        }
        .button {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 10px 5px;
        }
        .button:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 Setup XAMPP - LBP StartWeb</h1>";

class XamppSetup {
    private $connection;
    
    public function __construct() {
        echo "<div class='step'><h3>1. Testando Conexão com MySQL</h3>";
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
            echo "<div class='success'>✅ Conexão com MySQL estabelecida com sucesso!</div>";
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Erro na conexão: " . htmlspecialchars($e->getMessage()) . "</div>";
            echo "<p><strong>Possíveis soluções:</strong></p>";
            echo "<ul>";
            echo "<li>Verifique se o MySQL está rodando no XAMPP Control Panel</li>";
            echo "<li>Confirme se as credenciais em config-xampp.php estão corretas</li>";
            echo "<li>Tente reiniciar o MySQL no XAMPP</li>";
            echo "</ul>";
            die("</div></div></body></html>");
        }
        echo "</div>";
    }
    
    public function createDatabase() {
        echo "<div class='step'><h3>2. Criando Banco de Dados</h3>";
        try {
            $sql = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` 
                    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $this->connection->exec($sql);
            echo "<div class='success'>✅ Banco de dados '" . DB_NAME . "' criado com sucesso!</div>";
            
            $this->connection->exec("USE `" . DB_NAME . "`");
            
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Erro ao criar banco: " . htmlspecialchars($e->getMessage()) . "</div>";
            return false;
        }
        echo "</div>";
        return true;
    }
    
    public function createTables() {
        echo "<div class='step'><h3>3. Criando Tabelas</h3>";
        
        $tables = [
            'contacts' => $this->getContactsTableSQL(),
            'client_info' => $this->getClientInfoTableSQL(),
            'services' => $this->getServicesTableSQL(),
            'contact_services' => $this->getContactServicesTableSQL(),
            'email_logs' => $this->getEmailLogsTableSQL()
        ];
        
        foreach ($tables as $tableName => $sql) {
            try {
                $this->connection->exec($sql);
                echo "<div class='success'>✅ Tabela '$tableName' criada com sucesso!</div>";
            } catch (PDOException $e) {
                echo "<div class='error'>❌ Erro ao criar tabela '$tableName': " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
        echo "</div>";
    }
    
    private function getContactsTableSQL() {
        return "CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150),
            phone VARCHAR(20) NOT NULL,
            company VARCHAR(100),
            role VARCHAR(100),
            message TEXT NOT NULL,
            challenge TEXT,
            budget VARCHAR(50),
            timeline VARCHAR(50),
            contact_method VARCHAR(50),
            source VARCHAR(50) DEFAULT 'website',
            status ENUM('novo', 'em_andamento', 'respondido', 'convertido', 'perdido') DEFAULT 'novo',
            priority ENUM('baixa', 'media', 'alta', 'urgente') DEFAULT 'media',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            ip_address VARCHAR(45),
            user_agent TEXT,
            INDEX idx_email (email),
            INDEX idx_phone (phone),
            INDEX idx_status (status),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    }
    
    private function getClientInfoTableSQL() {
        return "CREATE TABLE IF NOT EXISTS client_info (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contact_id INT NOT NULL,
            company_size ENUM('autonomo', 'micro', 'pequena', 'media', 'grande'),
            industry VARCHAR(100),
            annual_revenue VARCHAR(50),
            employees_count INT,
            current_tools TEXT,
            main_challenges TEXT,
            goals TEXT,
            previous_consultancy BOOLEAN DEFAULT FALSE,
            how_found_us VARCHAR(100),
            referrer VARCHAR(100),
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    }
    
    private function getServicesTableSQL() {
        return "CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(50) UNIQUE NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            category VARCHAR(50),
            base_price DECIMAL(10,2),
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    }
    
    private function getContactServicesTableSQL() {
        return "CREATE TABLE IF NOT EXISTS contact_services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contact_id INT NOT NULL,
            service_code VARCHAR(50) NOT NULL,
            interest_level ENUM('baixo', 'medio', 'alto') DEFAULT 'medio',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    }
    
    private function getEmailLogsTableSQL() {
        return "CREATE TABLE IF NOT EXISTS email_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contact_id INT,
            email_to VARCHAR(150) NOT NULL,
            email_type ENUM('contact_form', 'auto_reply', 'follow_up', 'marketing') NOT NULL,
            subject VARCHAR(200),
            status ENUM('sent', 'failed', 'pending') DEFAULT 'pending',
            error_message TEXT,
            sent_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    }
    
    public function insertSampleServices() {
        echo "<div class='step'><h3>4. Inserindo Serviços de Exemplo</h3>";
        
        $services = [
            ['processos', 'Consultoria em Processos e Planilhas', 'Otimização de processos internos e criação de planilhas inteligentes', 'consultoria', 1500.00],
            ['dados', 'Análise de Dados', 'Transformação de dados em insights valiosos para tomada de decisões', 'analytics', 2000.00],
            ['experiencia', 'Otimização da Experiência do Cliente', 'Melhoria da jornada do cliente e implementação de melhorias', 'cx', 1800.00],
            ['treinamentos', 'Treinamentos e Workshops', 'Capacitação de equipes em ferramentas digitais e metodologias', 'educacao', 800.00],
            ['ferramentas', 'Implementação de Ferramentas Digitais', 'Seleção e implementação de ferramentas tecnológicas', 'tecnologia', 2500.00],
            ['sites', 'Desenvolvimento de Sites', 'Criação de sites modernos e responsivos', 'desenvolvimento', 3000.00],
            ['consultoria', 'Consultoria Geral', 'Consultoria estratégica abrangente', 'consultoria', 2200.00]
        ];
        
        try {
            $stmt = $this->connection->prepare(
                "INSERT INTO services (code, name, description, category, base_price) 
                 VALUES (?, ?, ?, ?, ?) 
                 ON DUPLICATE KEY UPDATE 
                 name = VALUES(name), 
                 description = VALUES(description), 
                 category = VALUES(category), 
                 base_price = VALUES(base_price)"
            );
            
            foreach ($services as $service) {
                $stmt->execute($service);
            }
            
            echo "<div class='success'>✅ " . count($services) . " serviços inseridos com sucesso!</div>";
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Erro ao inserir serviços: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        echo "</div>";
    }
    
    public function createSampleContact() {
        echo "<div class='step'><h3>5. Criando Contato de Teste</h3>";
        
        try {
            $stmt = $this->connection->prepare(
                "INSERT INTO contacts (name, email, phone, company, message, ip_address) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            
            $stmt->execute([
                'João Silva (Teste)',
                'joao@exemplo.com',
                '(11) 99999-9999',
                'Empresa Teste Ltda',
                'Esta é uma mensagem de teste criada automaticamente durante o setup.',
                '127.0.0.1'
            ]);
            
            echo "<div class='success'>✅ Contato de teste criado com sucesso!</div>";
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Erro ao criar contato de teste: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        echo "</div>";
    }
    
    public function showResults() {
        echo "<div class='step'><h3>🎉 Setup Concluído!</h3>";
        echo "<p><strong>O sistema está pronto para uso!</strong></p>";
        
        echo "<h4>🔗 Links Importantes:</h4>";
        echo "<a href='http://localhost/lbp-startweb/' class='button'>🏠 Site Principal</a>";
        echo "<a href='http://localhost/lbp-startweb/contato.php' class='button'>📝 Formulário de Contato</a>";
        echo "<a href='http://localhost/lbp-startweb/admin.php' class='button'>👨‍💼 Painel Admin</a>";
        echo "<a href='http://localhost/phpmyadmin' class='button'>🗄️ phpMyAdmin</a>";
        
        echo "<h4>👨‍💼 Credenciais do Admin:</h4>";
        echo "<p><strong>Usuário:</strong> admin<br>";
        echo "<strong>Senha:</strong> admin123</p>";
        
        echo "<h4>📊 Estatísticas do Banco:</h4>";
        try {
            $stmt = $this->connection->query("SELECT COUNT(*) as total FROM contacts");
            $contacts = $stmt->fetch()['total'];
            
            $stmt = $this->connection->query("SELECT COUNT(*) as total FROM services");
            $services = $stmt->fetch()['total'];
            
            echo "<p>✅ Contatos cadastrados: <strong>$contacts</strong><br>";
            echo "✅ Serviços disponíveis: <strong>$services</strong></p>";
            
        } catch (PDOException $e) {
            echo "<p>⚠️ Não foi possível carregar estatísticas</p>";
        }
        
        echo "</div>";
    }
    
    public function runFullSetup() {
        if ($this->createDatabase()) {
            $this->createTables();
            $this->insertSampleServices();
            $this->createSampleContact();
            $this->showResults();
        }
    }
}

// Executar setup
$setup = new XamppSetup();
$setup->runFullSetup();

echo "</div></body></html>";
?>
