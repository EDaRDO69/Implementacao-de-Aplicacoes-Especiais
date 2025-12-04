<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$smtpConfig = [
    'host'       => 'smart.iagentesmtp.com.br',
    'port'       => 587,
    'username'   => 'brum@faculdadedombosco.edu.br',
    'password'   => 'UXTSQ@Z&',
    'from_email' => '24221014@faculdadedombosco.com.br',
    'from_name'  => 'FDB Integrador - Teste',
    'encryption' => null // sem TLS/SSL (usa STARTTLS se disponível)
];

$mail = new PHPMailer(true);

try {
    // Configurações do servidor SMTP
    $mail->isSMTP();
    $mail->Host       = $smtpConfig['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpConfig['username'];
    $mail->Password   = $smtpConfig['password'];
    $mail->SMTPSecure = $smtpConfig['encryption']; // null = sem forçar SSL/TLS (usa STARTTLS se necessário)
    $mail->Port       = $smtpConfig['port'];
    $mail->CharSet    = 'UTF-8';

    // Desativar verificação de certificado (apenas para testes locais!)
    // $mail->SMTPOptions = [
    //     'ssl' => [
    //         'verify_peer' => false,
    //         'verify_peer_name' => false,
    //         'allow_self_signed' => true
    //     ]
    // ];

    // Remetente
    $mail->setFrom($smtpConfig['from_email'], $smtpConfig['from_name']);

    // Destinatário (exemplo)
    $mail->addAddress('liandersonfranco@gmail.com', 'Nome do Destinatário');

    // Responder para (opcional)
    // $mail->addReplyTo('resposta@exemplo.com', 'Respostas');

    // Assunto e corpo do e-mail
    $mail->Subject = 'Teste de Envio de E-mail via SMTP';
    $mail->Body    = '<h1>Olá!</h1><p>Este é um e-mail de teste enviado com PHPMailer.</p>';
    $mail->AltBody = 'Olá! Este é um e-mail de teste enviado com PHPMailer.'; // Texto puro

    // Enviar
    $mail->send();
    echo 'E-mail enviado com sucesso!';

} catch (Exception $e) {
    echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
}
?>