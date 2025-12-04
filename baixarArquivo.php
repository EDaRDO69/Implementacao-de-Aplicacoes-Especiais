<?php
    session_start();

    //Define o caminho para o arquivo, o nome que será salvo (neste caso é o nome do aluno) e por fim a extensão do arquivo
    $caminho = $_GET['arquivo'];
    $nomeArquivo = $_GET['nome'];
    $extensao = pathinfo($caminho, PATHINFO_EXTENSION);

    if (file_exists($caminho)) {
        //Se o arquivo existir, limpa buffers antigos
        if (ob_get_level()) {
            ob_end_clean();
        }

        //Define os cabeçalhos para o download
        header('Content-Description: File Transfer');
        //Força o download e não apenas abrir o bagulho no navegador
        header('Content-Type: application/octet-stream');
        //Define o nome do download
        header('Content-Disposition: attachment; filename="' . basename($nomeArquivo) . '.' . $extensao . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        //Define o tamanho do arquivo
        header('Content-Length: ' . filesize($caminho));

        //Lê o arquivo e envia para o buffer de saída
        readfile($caminho);
        exit;
    } else {
        //Se não existir, mostra toast de erro e volta pra página de gestão
        $_SESSION['message'] = "Erro: Arquivo não encontrado.";
        header("Location: gestaoAlunos.php");
        die;
    }
?>