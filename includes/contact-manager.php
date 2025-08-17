<?php
/**
 * Classe para gerenciar contatos e informações de clientes
 */

require_once 'database.php';

class ContactManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Salvar um novo contato no banco de dados
    public function saveContact($contactData) {
        try {
            $this->db->beginTransaction();

            // Dados principais do contato
            $contactInfo = [
                'name' => $contactData['name'],
                'email' => $contactData['email'] ?? null,
                'phone' => $contactData['phone'],
                'message' => $contactData['message']
            ];
            // Adiciona company e challenge se existirem
            if (!empty($contactData['company'])) {
                $contactInfo['company'] = $contactData['company'];
            }
            if (!empty($contactData['challenge'])) {
                $contactInfo['challenge'] = $contactData['challenge'];
            }
            $contactId = $this->db->insert('contacts', $contactInfo);



            // // Salvar serviço de interesse (FK)
            // if (!empty($contactData['service'])) {
            //     $this->db->insert('contact_services', [
            //         'contact_id' => $contactId,
            //         'service_code' => $contactData['service'],
            //         'interest_level' => 'medio'
            //     ]);
            // }

            // // Salvar informações adicionais (client_info)
            // $this->db->insert('client_info', [
            //     'contact_id' => $contactId,
            //     'how_found_us' => $contactData['how_found_us'] ?? 'website',
            //     'referrer' => $_SERVER['HTTP_REFERER'] ?? null,
            //     'notes' => '',
            //     'company_size' => $contactData['company_size'] ?? null
            // ]);

            $this->db->commit();
            return $contactId;
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Erro ao salvar contato: " . $e->getMessage());
            if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                throw new Exception("Erro ao salvar contato no banco de dados: " . $e->getMessage());
            } else {
                throw new Exception("Erro ao salvar contato no banco de dados");
            }
        }
    }

    // Buscar contato por ID
    public function getContact($contactId) {
        $sql = "SELECT c.*, ci.*, cs.service_code
                FROM contacts c
                LEFT JOIN client_info ci ON c.id = ci.contact_id
                LEFT JOIN contact_services cs ON c.id = cs.contact_id
                WHERE c.id = :contact_id";
        return $this->db->fetch($sql, ['contact_id' => $contactId]);
    }

    // Listar contatos
    public function getContacts($limit = 50, $offset = 0) {
        $sql = "SELECT c.*, ci.*, cs.service_code
                FROM contacts c
                LEFT JOIN client_info ci ON c.id = ci.contact_id
                LEFT JOIN contact_services cs ON c.id = cs.contact_id
                ORDER BY c.id DESC
                LIMIT :limit OFFSET :offset";
        return $this->db->fetchAll($sql, ['limit' => $limit, 'offset' => $offset]);
    }

    // Verificar se email já existe
    public function emailExists($email) {
        if (empty($email)) return false;
        $result = $this->db->fetch("SELECT id FROM contacts WHERE email = :email LIMIT 1", ['email' => $email]);
        return !empty($result);
    }

    // Verificar se telefone já existe
    public function phoneExists($phone) {
        $result = $this->db->fetch("SELECT id FROM contacts WHERE phone = :phone LIMIT 1", ['phone' => $phone]);
        return !empty($result);
    }
}
?>
