<?php
    session_start();
    include 'conexao.php';

    //Define as variaveis a partir dos POSTs do form
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $senha = $_POST['password'];

    //Sql para verificar se o email já está cadastrado
    $sqlVerificacao = "SELECT email FROM usuario WHERE email = '$email'";
    $result = $conn->query($sqlVerificacao);

    //Verificação, se o resultado tiver mais que 0 linhas, quer dizer que já ta lá. Mostra mensagem e volta para o register.html
    if ($result && $result->num_rows > 0) {
        $_SESSION['message'] = "E-mail já cadastrado";
        header("Location: register.html");
        exit;
    }

    //Sql de inserção na tabela usuario, com parametros
    $sql = "INSERT INTO usuario (usuario, senha, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    //Se não der certo, volta para a tela de register, sem fazer o insert
    if (!$stmt) {
        header("Location: register.html");
        die;
    }

    //Define os "?" e executa
    $stmt->bind_param("sss", $nome, $senha, $email);
    $stmt->execute();

    header("Location: login.html");
    exit;
?>
