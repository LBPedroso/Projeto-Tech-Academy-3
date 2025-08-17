<?php
// Exemplo de uso do PHPMailer no seu projeto
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

function enviarEmailTeste($destino, $assunto, $mensagem) {
    $mail = new PHPMailer(true);
    try {
        // Configurações do servidor SMTP (exemplo Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'seuemail@gmail.com'; // Altere para seu e-mail
        $mail->Password = 'suasenha'; // Altere para sua senha
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('seuemail@gmail.com', 'Seu Nome');
        $mail->addAddress($destino);
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagem;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return 'Erro ao enviar e-mail: ' . $mail->ErrorInfo;
    }
}
