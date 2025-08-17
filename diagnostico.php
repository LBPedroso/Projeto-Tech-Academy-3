// ...existing code...

// ...existing code...
// ...existing code...
<?php
require_once 'config.php';
// require_once 'includes/email-handler.php';
require_once 'includes/contact-manager.php';

$page_title = 'Diagnóstico Gratuito';
$page_description = 'Solicite seu diagnóstico gratuito e agilize o atendimento da LBP StartWeb.';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $company = sanitize_input($_POST['company'] ?? '');
    $challenge = sanitize_input($_POST['challenge'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    if (empty($message)) {
        $message = '-'; // Garante que o campo message nunca será vazio
    }

    $errors = [];
    if (empty($name)) $errors[] = 'Nome é obrigatório';
    if (empty($phone)) $errors[] = 'Telefone é obrigatório';
    if (empty($challenge)) $errors[] = 'Descreva seu desafio';
    if (!empty($email) && !validate_email($email)) $errors[] = 'E-mail inválido';

    if (empty($errors)) {
        $formData = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'company' => $company,
            'challenge' => $challenge,
            'message' => $message,
            'service' => 'diagnostico',
        ];
        try {
            require_once __DIR__ . '/vendor/autoload.php';
            $contactManager = new ContactManager();
            $contactId = $contactManager->saveContact($formData);

            // Envio de e-mail com PHPMailer
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'seuemail@gmail.com'; // Altere para seu e-mail
                $mail->Password = 'suasenha'; // Altere para sua senha
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->setFrom('seuemail@gmail.com', 'Seu Nome');
                $mail->addAddress('destino@email.com'); // Altere para o e-mail de destino
                $mail->isHTML(true);
                $mail->Subject = 'Novo pedido de diagnóstico';
                $mail->Body =
                    '<b>Nome:</b> ' . htmlspecialchars($name) . '<br>' .
                    '<b>Telefone:</b> ' . htmlspecialchars($phone) . '<br>' .
                    '<b>E-mail:</b> ' . htmlspecialchars($email) . '<br>' .
                    '<b>Empresa:</b> ' . htmlspecialchars($company) . '<br>' .
                    '<b>Desafio:</b> ' . nl2br(htmlspecialchars($challenge)) . '<br>' .
                    '<b>Mensagem:</b> ' . nl2br(htmlspecialchars($message));
                $mail->send();
            } catch (Exception $e) {
                // Não exibe detalhes para o usuário
            }

            $success_message = 'Obrigado pelo seu contato! Recebemos sua mensagem e entraremos em contato em breve.';
            $name = $phone = $email = $company = $challenge = $message = '';
        } catch (Exception $e) {
            if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                $error_message = 'ERRO DETALHADO: ' . htmlspecialchars($e->getMessage());
            } else {
                $error_message = 'Erro ao enviar. Tente novamente.';
            }
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>
<section class="diagnostico-hero">
    <div class="container">
        <h1>Solicite seu Diagnóstico Gratuito</h1>
        <p>Preencha o formulário abaixo para agilizar o atendimento e receber uma análise personalizada.</p>
    </div>
</section>
<section class="diagnostico-form-section">
    <div class="container">
        <?php if ($success_message): ?>
            <div class="alert alert-success"><p><?php echo $success_message; ?></p></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-error"><p><?php echo $error_message; ?></p></div>
        <?php endif; ?>
        <form method="POST" class="diagnostico-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nome Completo *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Telefone/WhatsApp *</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="company">Empresa</label>
                    <input type="text" id="company" name="company" value="<?php echo htmlspecialchars($company ?? ''); ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="challenge">Descreva seu principal desafio *</label>
                <textarea id="challenge" name="challenge" rows="3" required><?php echo htmlspecialchars($challenge ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="message">Mensagem adicional</label>
                <textarea id="message" name="message" rows="4"><?php echo htmlspecialchars($message ?? ''); ?></textarea>
            </div>
            <button type="submit" class="submit-button">Solicitar Diagnóstico</button>
        </form>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
