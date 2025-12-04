<?php
    session_start();
    include 'conexao.php';

    //Define o email e senha pelo POST do form
    $email = $_POST['email'];
    $senha = $_POST['password'];

    //Monta o sql de pesquisa com parametros
    $sql = "SELECT usuario, senha, email FROM usuario WHERE email = ?";
    //Testa o sql
    $stmt = $conn->prepare($sql);

    //Se não der certo volta pro login
    if (!$stmt) {
        header("Location: login.html");
        exit;
    }

    //Define o "?" do sql com o email
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    //Faz o login e tals. O $hashNoBanco seria para depois quando usar hash na senha, ao inves de direto no banco
    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hashNoBanco = $row['senha'];

        if ($senha === $hashNoBanco) {
            session_regenerate_id(true);
            $_SESSION['nome'] = $row['usuario'];
            $_SESSION['email'] = $email;
            header("Location: dashboard.php");
            exit;
        }
    }

    session_destroy();
    header("Location: login.html");
    exit;
?>