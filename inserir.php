<?php
    session_start();
    include 'conexao.php';
    //Inclusão do php com a função de registrar logs, não sei se precisa pra pegar a função, mas coloquei mesmo assim
    include 'registraLog.php';

    //Define as variaveis com os post do formulario
    $matricula = $_POST['matricula'];
    $nome = $_POST['nome'];
    $celular = $_POST['celular'];
    $email = $_POST['email'];
    $situacao = ($_POST['situacao'] == 'Aprovado') ? 'Ap' : 'Pe';

    //Para depois no sql entrar como null ou o caminho certo do arquivo, se não aparece como vazio só
    $docOab = null;

    //Se o arquivo está setado e não deu erro
    if (isset($_FILES['doc']) && $_FILES['doc']['error'] === UPLOAD_ERR_OK) {
        $diretorio = "upload/";
        $arquivo = $_FILES['doc'];
        
        //Nome do arquivo com um ID unico e um nome do próprio arquivo enviado
        $nomeFinal = uniqid() . "-" . basename($arquivo["name"]);
        $caminhoCompleto = $diretorio . $nomeFinal;

        //Verifica se o upload é válido e já faz o upload. Se não for mostra o erro
        if (!move_uploaded_file($arquivo["tmp_name"], $caminhoCompleto)) {
            $_SESSION['message'] = 'Erro ao fazer upload do arquivo.';
            header("Location: gestaoAlunos.php");
            $conn->close();
            die;
        }
    }

    //Se o caminho estiver setado, ou seja, passou pelo IF de cima, define o $docOab com o caminho
    if(isset($caminhoCompleto)) {
        $docOab = $caminhoCompleto;
    }

    //Sql para inserção do bagulho
    $sql = "INSERT INTO alunos (matricula, nome, celular, email, aprovado_oab, doc_oab) 
            VALUES ('$matricula', '$nome', '$celular', '$email', '$situacao', '$docOab')";

    //Tenta conexão, se funcionar registra o log e mostra mensagem, se não só mostra mensagem de erro
    if ($conn->query($sql) === TRUE) {
        registraLog("Inserção de Aluno", $_SESSION['nome'], isset($docOab) ? $docOab : "-");
        $_SESSION['message'] = 'Inserido com Sucesso';
    }
    else {
        $_SESSION['message'] = 'Erro ao deletar ' . $conn->error;
    }

    //Volta para tela de gestão de alunos e encerra conexão.
    header("Location: gestaoAlunos.php");
    $conn->close();
    exit;
?>