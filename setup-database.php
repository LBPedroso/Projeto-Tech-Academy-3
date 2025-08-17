<?php
/**
 * Script de configuração e criação do banco de dados
 * Execute este arquivo apenas uma vez para criar as tabelas
 */

require_once 'config.php';

class DatabaseSetup {
    private $connection;
    
    public function __construct() {
        try {
            // Conectar sem especificar banco para criar o banco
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
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }
    
    public function createDatabase() {
        try {
            $sql = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` 
                    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $this->connection->exec($sql);
            echo "✅ Banco de dados '" . DB_NAME . "' criado com sucesso!\n";
            
            // Selecionar o banco criado
            $this->connection->exec("USE `" . DB_NAME . "`");
            
        } catch (PDOException $e) {
            die("❌ Erro ao criar banco: " . $e->getMessage());
        }
    }
    
    public function createTables() {
        $tables = [
            $this->createContactsTable(),
            $this->createClientInfoTable(),
            $this->createServicesTable(),
            $this->createContactServicesTable(),
            $this->createEmailLogsTable()
        ];
        
        foreach ($tables as $tableName => $sql) {
            try {
                $this->connection->exec($sql);
                echo "✅ Tabela '$tableName' criada com sucesso!\n";
            } catch (PDOException $e) {
                echo "❌ Erro ao criar tabela '$tableName': " . $e->getMessage() . "\n";
            }
        }
    }
    
    private function createContactsTable() {
        $sql = "CREATE TABLE IF NOT EXISTS contacts (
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
            INDEX idx_created (created_at),
            INDEX idx_company (company)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        return ['contacts' => $sql];
    }
    
    private function createClientInfoTable() {
        $sql = "CREATE TABLE IF NOT EXISTS client_info (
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
        
        return ['client_info' => $sql];
    }
    
    private function createServicesTable() {
        $sql = "CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(50) UNIQUE NOT NULL,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            category VARCHAR(50),
            base_price DECIMAL(10,2),
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        return ['services' => $sql];
    }
    
    private function createContactServicesTable() {
        $sql = "CREATE TABLE IF NOT EXISTS contact_services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contact_id INT NOT NULL,
            service_code VARCHAR(50) NOT NULL,
            interest_level ENUM('baixo', 'medio', 'alto') DEFAULT 'medio',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
            INDEX idx_contact_service (contact_id, service_code)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        return ['contact_services' => $sql];
    }
    
    private function createEmailLogsTable() {
        $sql = "CREATE TABLE IF NOT EXISTS email_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            contact_id INT,
            email_to VARCHAR(150) NOT NULL,
            email_type ENUM('contact_form', 'auto_reply', 'follow_up', 'marketing') NOT NULL,
            subject VARCHAR(200),
            status ENUM('sent', 'failed', 'pending') DEFAULT 'pending',
            error_message TEXT,
            sent_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL,
            INDEX idx_email_type (email_type),
            INDEX idx_status (status),
            INDEX idx_sent_at (sent_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        return ['email_logs' => $sql];
    }
    
    public function insertDefaultServices() {
        $services = [
            ['processos', 'Consultoria em Processos e Planilhas', 'Otimização de processos internos e criação de planilhas inteligentes', 'consultoria', 1500.00],
            ['dados', 'Análise de Dados', 'Transformação de dados em insights valiosos para tomada de decisões', 'analytics', 2000.00],
            ['experiencia', 'Otimização da Experiência do Cliente', 'Melhoria da jornada do cliente e implementação de melhorias', 'cx', 1800.00],
            ['treinamentos', 'Treinamentos e Workshops', 'Capacitação de equipes em ferramentas digitais e metodologias', 'educacao', 800.00],
            ['ferramentas', 'Implementação de Ferramentas Digitais', 'Seleção e implementação de ferramentas tecnológicas', 'tecnologia', 2500.00],
            ['sites', 'Desenvolvimento de Sites', 'Criação de sites modernos e responsivos', 'desenvolvimento', 3000.00],
            ['consultoria', 'Consultoria Geral', 'Consultoria estratégica abrangente', 'consultoria', 2200.00]
        ];
        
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
            try {
                $stmt->execute($service);
            } catch (PDOException $e) {
                echo "⚠️ Erro ao inserir serviço {$service[0]}: " . $e->getMessage() . "\n";
            }
        }
        
        echo "✅ Serviços padrão inseridos com sucesso!\n";
    }
    
    public function runSetup() {
        echo "🚀 Iniciando configuração do banco de dados...\n\n";
        
        $this->createDatabase();
        $this->createTables();
        $this->insertDefaultServices();
        
        echo "\n🎉 Configuração do banco de dados concluída com sucesso!\n";
        echo "📋 Tabelas criadas:\n";
        echo "   - contacts (contatos do site)\n";
        echo "   - client_info (informações detalhadas dos clientes)\n";
        echo "   - services (serviços oferecidos)\n";
        echo "   - contact_services (relação contato-serviços)\n";
        echo "   - email_logs (logs de emails enviados)\n\n";
        echo "💡 Próximo passo: Configure as credenciais do banco em config.php\n";
    }
}

// Executar apenas se chamado diretamente
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $setup = new DatabaseSetup();
    $setup->runSetup();
}
?>
