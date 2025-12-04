<?php
    //Inclusão da bilioteca phpMailer
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    session_start();
    include 'conexao.php';
    //Inclusão do php com a função de registrar logs, não sei se precisa pra pegar a função, mas coloquei mesmo assim
    include 'registraLog.php';
    require 'vendor/autoload.php';

    $nomeUsuario = $_SESSION['nome'];
    $emailUsuario = $_POST['remetente'];
    $emailDestinario = $_POST['destinatario'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];
    $status = $_POST['status'];

    $sql = "INSERT INTO email (remetente, destinatario, mensagem, status, assunto) 
            VALUES ('$emailUsuario', '$emailDestinario', '$mensagem', '$status', '$assunto')";

    if (!$conn->query($sql)) {
        $_SESSION['message'] = 'Erro ao salvar no banco.';
        header("Location: comunicacao.php");
        exit;
    }

    if($status == "e") {
        $smtpConfig = [
            'host'       => 'smart.iagentesmtp.com.br',
            'port'       => 587,
            'username'   => 'brum@faculdadedombosco.edu.br',
            'password'   => 'UXTSQ@Z&',
            'from_email' => '24221014@faculdadedombosco.com.br',
            'from_name'  => 'APROVADOS OAB - ' . $nomeUsuario,
            'encryption' => null // sem TLS/SSL (usa STARTTLS se disponível)
        ];

        $mail = new PHPMailer(true);

        try {
            //Configurações do servidor SMTP
            $mail->isSMTP();
            $mail->Host       = $smtpConfig['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtpConfig['username'];
            $mail->Password   = $smtpConfig['password'];
            $mail->SMTPSecure = $smtpConfig['encryption']; // null = sem forçar SSL/TLS (usa STARTTLS se necessário)
            $mail->Port       = $smtpConfig['port'];
            $mail->CharSet    = 'UTF-8';

            //Remetente
            $mail->setFrom($smtpConfig['from_email'], $smtpConfig['from_name']);
            $mail->addReplyTo($emailUsuario, $nomeUsuario);

            //Destinatário (exemplo)
            $mail->addAddress($emailDestinario, 'Nome do Destinatário');

            //Assunto e corpo do e-mail
            $mail->Subject = $assunto;
            $mail->Body    = '<p>' . $mensagem . '</p>';
            $mail->AltBody = $mensagem; // Texto puro

            //Enviar
            $mail->send();
            registraLog("Envio de Email", $_SESSION['nome']);
            $_SESSION['message'] = 'E-mail enviado com sucesso.';

        } catch (Exception $e) {
            $_SESSION['message'] = "Erro ao enviar e-mail: {$mail->ErrorInfo}";
        }
    } else {
        registraLog("Envio de Email", $_SESSION['nome'], "-");
        $_SESSION['message'] = 'Salvo com sucesso. Será enviado depois.';
    }

    header("Location: comunicacao.php");
    exit;
?>