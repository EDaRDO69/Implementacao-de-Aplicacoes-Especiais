<?php

    session_start();
    include 'conexao.php';
    //Inclusão do php com a função de registrar logs, não sei se precisa pra pegar a função, mas coloquei mesmo assim
    include 'registraLog.php';

    //Define todos os campos aqui pra editar no sql depois
    $id = $_GET['id'];
    $matricula = $_POST['matricula'];
    $nome = $_POST['nome'];
    $celular = $_POST['celular'];
    $email = $_POST['email'];
    $situacao = ($_POST['situacao'] == 'Aprovado') ? 'Ap' : 'Pe';

    //Documento que vai ser adicionado/editado
    $docOab = null;

    //Se o arquivo estiver definido e não deu erro, vai definir os bagulho e fazer o upload
    if (isset($_FILES['doc']) && $_FILES['doc']['error'] === UPLOAD_ERR_OK) {
        $diretorio = "upload/";
        $arquivo = $_FILES['doc'];
        
        //Nome final que vai ter um ID unico + o nome do arquivo
        $nomeFinal = uniqid() . "-" . basename($arquivo["name"]);
        $caminhoCompleto = $diretorio . $nomeFinal;

        //Verifica se é um upload válido, se não for, mostra erro e volta para a tela de gestão
        if (!move_uploaded_file($arquivo["tmp_name"], $caminhoCompleto)) {
            $_SESSION['message'] = 'Erro ao fazer upload do arquivo.';
            header("Location: gestaoAlunos.php");
            $conn->close();
            die;
        }
    }

    //Se o caminho completo estiver definido, ou seja, entrou no IF acima, define o $docOab com o mesmo caminho, para colocar no banco
    if(isset($caminhoCompleto)) {
        $docOab = $caminhoCompleto;
    }

    //Se o ID não estiver vazio, nunca vai estar, só pra conferir mesmo, monta o sql *obs: sql ta "Errado", depois precisa arrumar
    if (!empty($id)) {
        $sql = "UPDATE alunos SET 
                matricula = '$matricula', 
                nome  = '$nome', 
                celular = '$celular', 
                email = '$email',
                aprovado_oab = '$situacao',
                doc_oab = '$docOab'
                WHERE id = $id";  
    }

    //Testa a conexão, se funcionar registra o log e mostra mensagem de sucesso, caso não, só mostra mensagem de erro
    if ($conn->query($sql) === TRUE) {
        registraLog("Edição de Aluno", $_SESSION['nome'], isset($docOab) ? $docOab : "-");
        $_SESSION['message'] = 'Atualizado com Sucesso';
    }
    else {
        $_SESSION['message'] = 'Erro ao deletar ' . $conn->error; 
    }

    //Volta para pagina e encerra a conexão
    header("Location: gestaoAlunos.php");
    $conn->close();
    exit;
?>