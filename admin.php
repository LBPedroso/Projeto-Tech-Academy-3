<?php
require_once 'config.php';
require_once 'includes/contact-manager.php';

// Verificação básica de acesso (você pode implementar um sistema de login mais robusto)
session_start();
$admin_password = 'admin123'; // Mude esta senha!

if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['admin_password'])) {
        if ($_POST['admin_password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $login_error = "Senha incorreta!";
        }
    }
    
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin - LBP StartWeb</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 50px; }
                .login-form { max-width: 400px; margin: 100px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
                .login-form h2 { text-align: center; color: #2c3e50; }
                .form-group { margin-bottom: 20px; }
                .form-group label { display: block; margin-bottom: 5px; color: #666; }
                .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
                .btn { background: #3498db; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
                .btn:hover { background: #2980b9; }
                .error { color: #e74c3c; text-align: center; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class="login-form">
                <h2>Painel Administrativo</h2>
                <?php if (isset($login_error)): ?>
                    <div class="error"><?php echo $login_error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="admin_password">Senha de Acesso:</label>
                        <input type="password" id="admin_password" name="admin_password" required>
                    </div>
                    <button type="submit" class="btn">Entrar</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Usuário autenticado - carregar dados
$contactManager = new ContactManager();

// Processar ações
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'update_status':
            if (isset($_POST['contact_id']) && isset($_POST['status'])) {
                $contactManager->updateContactStatus($_POST['contact_id'], $_POST['status'], $_POST['notes'] ?? null);
                header('Location: admin.php');
                exit;
            }
            break;
        case 'logout':
            session_destroy();
            header('Location: admin.php');
            exit;
    }
}

// Filtros
$filters = [];
if (!empty($_GET['status'])) $filters['status'] = $_GET['status'];
if (!empty($_GET['service'])) $filters['service'] = $_GET['service'];
if (!empty($_GET['date_from'])) $filters['date_from'] = $_GET['date_from'];
if (!empty($_GET['date_to'])) $filters['date_to'] = $_GET['date_to'];
if (!empty($_GET['search'])) $filters['search'] = $_GET['search'];

// Buscar contatos e estatísticas
$contacts = $contactManager->getContacts($filters, 50, 0);
$stats = $contactManager->getContactStats();
$popularServices = $contactManager->getPopularServices(5);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - LBP StartWeb</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
        .header { background: #2c3e50; color: white; padding: 20px; }
        .header h1 { display: inline-block; }
        .logout { float: right; background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .logout:hover { background: #c0392b; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #3498db; }
        .stat-label { color: #666; margin-top: 5px; }
        .filters { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end; }
        .form-group { margin-bottom: 10px; }
        .form-group label { display: block; margin-bottom: 5px; color: #666; font-size: 0.9rem; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #2980b9; }
        .btn-small { padding: 5px 10px; font-size: 0.8rem; }
        .table-container { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #2c3e50; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; color: white; }
        .status-novo { background: #3498db; }
        .status-em_andamento { background: #f39c12; }
        .status-respondido { background: #27ae60; }
        .status-convertido { background: #2ecc71; }
        .status-perdido { background: #e74c3c; }
        .priority { padding: 2px 6px; border-radius: 3px; font-size: 0.7rem; }
        .priority-baixa { background: #95a5a6; color: white; }
        .priority-media { background: #f39c12; color: white; }
        .priority-alta { background: #e67e22; color: white; }
        .priority-urgente { background: #e74c3c; color: white; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 15% auto; padding: 20px; width: 80%; max-width: 500px; border-radius: 10px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: black; }
        .contact-details { margin: 15px 0; }
        .contact-details strong { color: #2c3e50; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Painel Administrativo - LBP StartWeb</h1>
        <a href="?action=logout" class="logout">Sair</a>
        <div style="clear: both;"></div>
    </div>

    <div class="container">
        <!-- Estatísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_contacts']; ?></div>
                <div class="stat-label">Total de Contatos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['novos']; ?></div>
                <div class="stat-label">Novos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['em_andamento']; ?></div>
                <div class="stat-label">Em Andamento</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['convertidos']; ?></div>
                <div class="stat-label">Convertidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format(($stats['convertidos'] / max($stats['total_contacts'], 1)) * 100, 1); ?>%</div>
                <div class="stat-label">Taxa de Conversão</div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filters">
            <form method="GET">
                <div class="filters-grid">
                    <div class="form-group">
                        <label>Buscar:</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Nome, email, empresa...">
                    </div>
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="status">
                            <option value="">Todos</option>
                            <option value="novo" <?php echo ($_GET['status'] ?? '') === 'novo' ? 'selected' : ''; ?>>Novo</option>
                            <option value="em_andamento" <?php echo ($_GET['status'] ?? '') === 'em_andamento' ? 'selected' : ''; ?>>Em Andamento</option>
                            <option value="respondido" <?php echo ($_GET['status'] ?? '') === 'respondido' ? 'selected' : ''; ?>>Respondido</option>
                            <option value="convertido" <?php echo ($_GET['status'] ?? '') === 'convertido' ? 'selected' : ''; ?>>Convertido</option>
                            <option value="perdido" <?php echo ($_GET['status'] ?? '') === 'perdido' ? 'selected' : ''; ?>>Perdido</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Data de:</label>
                        <input type="date" name="date_from" value="<?php echo $_GET['date_from'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Data até:</label>
                        <input type="date" name="date_to" value="<?php echo $_GET['date_to'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn">Filtrar</button>
                        <button type="button" onclick="exportContacts()" class="btn" style="background: #27ae60; margin-left: 10px;">Exportar CSV</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de Contatos -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Empresa</th>
                        <th>Telefone</th>
                        <th>Email</th>
                        <th>Serviço</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><?php echo str_pad($contact['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><strong><?php echo htmlspecialchars($contact['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($contact['company'] ?? '-'); ?></td>
                            <td>
                                <a href="https://api.whatsapp.com/send?phone=55<?php echo preg_replace('/[^0-9]/', '', $contact['phone']); ?>" target="_blank">
                                    <?php echo htmlspecialchars($contact['phone']); ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($contact['email']): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>">
                                        <?php echo htmlspecialchars($contact['email']); ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($contact['services'] ?? '-'); ?></td>
                            <td>
                                <span class="status status-<?php echo $contact['status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $contact['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($contact['created_at'])); ?></td>
                            <td>
                                <button onclick="viewContact(<?php echo $contact['id']; ?>)" class="btn btn-small">Ver</button>
                                <button onclick="updateStatus(<?php echo $contact['id']; ?>)" class="btn btn-small">Status</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para visualizar contato -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="contactDetails"></div>
        </div>
    </div>

    <!-- Modal para atualizar status -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeStatusModal()">&times;</span>
            <h3>Atualizar Status</h3>
            <form method="POST" action="?action=update_status">
                <input type="hidden" id="statusContactId" name="contact_id">
                <div class="form-group">
                    <label>Novo Status:</label>
                    <select name="status" required>
                        <option value="novo">Novo</option>
                        <option value="em_andamento">Em Andamento</option>
                        <option value="respondido">Respondido</option>
                        <option value="convertido">Convertido</option>
                        <option value="perdido">Perdido</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Observações:</label>
                    <textarea name="notes" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
                </div>
                <button type="submit" class="btn">Atualizar</button>
            </form>
        </div>
    </div>

    <script>
        function viewContact(contactId) {
            document.getElementById('contactDetails').innerHTML = '<p>Carregando detalhes do contato...</p>';
            document.getElementById('contactModal').style.display = 'block';
            
            fetch(`api.php?action=get_contact&id=${contactId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const contact = data.contact;
                        const detailsHtml = `
                            <h3>Contato #${contact.protocol}</h3>
                            <div class="contact-details">
                                <p><strong>Nome:</strong> ${contact.name}</p>
                                <p><strong>Email:</strong> ${contact.email || 'Não informado'}</p>
                                <p><strong>Telefone:</strong> 
                                    <a href="https://api.whatsapp.com/send?phone=55${contact.phone.replace(/[^0-9]/g, '')}" target="_blank">
                                        ${contact.phone}
                                    </a>
                                </p>
                                <p><strong>Empresa:</strong> ${contact.company || 'Não informado'}</p>
                                <p><strong>Cargo:</strong> ${contact.role || 'Não informado'}</p>
                                <p><strong>Serviços de Interesse:</strong> ${contact.services || 'Não especificado'}</p>
                                <p><strong>Orçamento:</strong> ${contact.budget || 'Não informado'}</p>
                                <p><strong>Prazo:</strong> ${contact.timeline || 'Não informado'}</p>
                                <p><strong>Método de Contato Preferido:</strong> ${contact.contact_method || 'Não especificado'}</p>
                                <p><strong>Status:</strong> <span class="status status-${contact.status}">${contact.status.replace('_', ' ')}</span></p>
                                <p><strong>Data do Contato:</strong> ${new Date(contact.created_at).toLocaleString('pt-BR')}</p>
                                <p><strong>IP:</strong> ${contact.ip_address || 'Não registrado'}</p>
                            </div>
                            <div class="contact-details">
                                <h4>Mensagem:</h4>
                                <p style="background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 3px solid #3498db;">
                                    ${contact.message}
                                </p>
                            </div>
                            ${contact.challenge ? `
                            <div class="contact-details">
                                <h4>Principal Desafio:</h4>
                                <p style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 3px solid #ffc107;">
                                    ${contact.challenge}
                                </p>
                            </div>
                            ` : ''}
                            ${contact.notes ? `
                            <div class="contact-details">
                                <h4>Observações:</h4>
                                <pre style="background: #f8f9fa; padding: 15px; border-radius: 5px; white-space: pre-wrap; font-family: Arial, sans-serif; font-size: 0.9rem;">
${contact.notes}
                                </pre>
                            </div>
                            ` : ''}
                        `;
                        document.getElementById('contactDetails').innerHTML = detailsHtml;
                    } else {
                        document.getElementById('contactDetails').innerHTML = '<p>Erro ao carregar detalhes: ' + data.error + '</p>';
                    }
                })
                .catch(error => {
                    document.getElementById('contactDetails').innerHTML = '<p>Erro na requisição: ' + error.message + '</p>';
                });
        }

        function updateStatus(contactId) {
            document.getElementById('statusContactId').value = contactId;
            document.getElementById('statusModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('contactModal').style.display = 'none';
        }

        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        function exportContacts() {
            const params = new URLSearchParams(window.location.search);
            params.set('action', 'export_contacts');
            
            fetch(`api.php?${params.toString()}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        downloadCSV(data.csv_data, 'contatos_lbp_startweb.csv');
                    } else {
                        alert('Erro ao exportar: ' + data.error);
                    }
                })
                .catch(error => {
                    alert('Erro na requisição: ' + error.message);
                });
        }

        function downloadCSV(csvData, filename) {
            const csvContent = csvData.map(row => 
                row.map(cell => `"${cell.toString().replace(/"/g, '""')}"`).join(',')
            ).join('\n');
            
            const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', filename);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Atualizar estatísticas automaticamente
        function updateStats() {
            fetch('api.php?action=get_stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Atualizar números nas estatísticas
                        console.log('Estatísticas atualizadas', data.stats);
                    }
                })
                .catch(error => console.error('Erro ao atualizar estatísticas:', error));
        }

        // Atualizar a cada 5 minutos
        setInterval(updateStats, 300000);

        // Fechar modal clicando fora
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
