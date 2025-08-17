<?php
require_once 'config.php';
require_once 'includes/contact-manager.php';

// Verificar se é uma requisição AJAX e se o usuário está logado
// Endpoint público para retornar todos os contatos em JSON para o front-end
if (isset($_GET['public']) && $_GET['public'] === 'contacts') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $contactManager = new ContactManager();
        $contacts = $contactManager->getContacts([], 100, 0); // Retorna até 100 contatos
        echo json_encode([
            'success' => true,
            'data' => $contacts
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
    exit;
}

// Definir tipo de resposta como JSON
header('Content-Type: application/json');

$contactManager = new ContactManager();
$action = $_GET['action'];

try {
    switch ($action) {
        case 'get_contact':
            if (!isset($_GET['id'])) {
                throw new Exception('ID do contato não fornecido');
            }
            
            $contactId = (int)$_GET['id'];
            $contact = $contactManager->getContact($contactId);
            
            if (!$contact) {
                throw new Exception('Contato não encontrado');
            }
            
            // Formatar dados para exibição
            $response = [
                'success' => true,
                'contact' => [
                    'id' => $contact['id'],
                    'protocol' => str_pad($contact['id'], 6, '0', STR_PAD_LEFT),
                    'name' => $contact['name'],
                    'email' => $contact['email'],
                    'phone' => $contact['phone'],
                    'company' => $contact['company'],
                    'role' => $contact['role'],
                    'message' => $contact['message'],
                    'challenge' => $contact['challenge'],
                    'budget' => $contact['budget'],
                    'timeline' => $contact['timeline'],
                    'contact_method' => $contact['contact_method'],
                    'status' => $contact['status'],
                    'priority' => $contact['priority'],
                    'services' => $contact['services'],
                    'created_at' => $contact['created_at'],
                    'updated_at' => $contact['updated_at'],
                    'ip_address' => $contact['ip_address'],
                    'company_size' => $contact['company_size'],
                    'industry' => $contact['industry'],
                    'notes' => $contact['notes']
                ]
            ];
            
            echo json_encode($response);
            break;
            
        case 'get_stats':
            $dateFrom = $_GET['date_from'] ?? null;
            $dateTo = $_GET['date_to'] ?? null;
            
            $stats = $contactManager->getContactStats($dateFrom, $dateTo);
            $popularServices = $contactManager->getPopularServices(10);
            
            $response = [
                'success' => true,
                'stats' => $stats,
                'popular_services' => $popularServices
            ];
            
            echo json_encode($response);
            break;
            
        case 'update_contact':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['contact_id'])) {
                throw new Exception('ID do contato não fornecido');
            }
            
            $contactId = (int)$input['contact_id'];
            $status = $input['status'] ?? null;
            $notes = $input['notes'] ?? null;
            
            if ($status) {
                $result = $contactManager->updateContactStatus($contactId, $status, $notes);
                
                $response = [
                    'success' => true,
                    'message' => 'Status atualizado com sucesso',
                    'updated_rows' => $result
                ];
            } else {
                throw new Exception('Dados insuficientes para atualização');
            }
            
            echo json_encode($response);
            break;
            
        case 'export_contacts':
            $filters = [];
            if (!empty($_GET['status'])) $filters['status'] = $_GET['status'];
            if (!empty($_GET['service'])) $filters['service'] = $_GET['service'];
            if (!empty($_GET['date_from'])) $filters['date_from'] = $_GET['date_from'];
            if (!empty($_GET['date_to'])) $filters['date_to'] = $_GET['date_to'];
            
            $contacts = $contactManager->getContacts($filters, 1000, 0);
            
            // Preparar dados para CSV
            $csvData = [];
            $csvData[] = [
                'Protocolo', 'Nome', 'Email', 'Telefone', 'Empresa', 'Cargo', 
                'Serviço', 'Mensagem', 'Status', 'Data Contato', 'Orçamento', 'Prazo'
            ];
            
            foreach ($contacts as $contact) {
                $csvData[] = [
                    str_pad($contact['id'], 6, '0', STR_PAD_LEFT),
                    $contact['name'],
                    $contact['email'] ?: '',
                    $contact['phone'],
                    $contact['company'] ?: '',
                    $contact['role'] ?: '',
                    $contact['services'] ?: '',
                    substr($contact['message'], 0, 100) . '...',
                    ucfirst(str_replace('_', ' ', $contact['status'])),
                    date('d/m/Y H:i', strtotime($contact['created_at'])),
                    $contact['budget'] ?: '',
                    $contact['timeline'] ?: ''
                ];
            }
            
            $response = [
                'success' => true,
                'csv_data' => $csvData,
                'total_records' => count($contacts)
            ];
            
            echo json_encode($response);
            break;
            
        default:
            throw new Exception('Ação não reconhecida');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
