<?php
    session_start();
    include 'conexao.php';
    //Inclusão do php com a função de registrar logs, não sei se precisa pra pegar a função, mas coloquei mesmo assim
    include 'registraLog.php';

    //Pega o ID passado por get no href do bagulho
    $id = $_GET['id'];

    //Sql pra deletar a partir do ID passado
    $sql = "DELETE FROM alunos WHERE id = $id";
    
    //Testa se funcionou o sql, se sim registra o log e define a mensagem de deletado, se não só fala que deu erro e mostra o erro
    if($conn->query($sql) === TRUE) {
        //echo "<script>alert('Registro deletado com sucesso!'); window.location='gestaoAlunos.php';</script>";
        registraLog("Remoção de Aluno", $_SESSION['nome'], "-");
        $_SESSION['message'] = 'Deletado com Sucesso';
    } else {
        //echo "Erro ao deletar: " . $conn->error;
        $_SESSION['message'] = 'Erro ao deletar ' . $conn->error; 
    }
     
    //Volta para gestão alunos (que no caso é a tabela, fiquei com preguiça de mudar, que se f***) e fecha a conexão e da um exit pra ter certeza que parou tudo
    header("Location: gestaoAlunos.php");
    $conn->close();
    exit;

?>