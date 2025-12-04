<?php
    session_start();
    include 'conexao.php';
    //Inclusão do php com a função de registrar logs, não sei se precisa pra pegar a função, mas coloquei mesmo assim
    include 'registraLog.php';
    //Inclusão do autoload do composer e a biblioteca do phpOffice
    require 'vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;

    //Pega o nome do arquivo e coloca na variavel
    $arquivo = $_FILES['arquivo']['tmp_name'];
    $nomeArquivo = $_FILES['arquivo']['name'];

    //Para contagem de inserções
    $qtdInserida = 0;

    //Define as colunas que serão obrigatórias estarem presentes na tabela.
    //Sugestão de adição: Download de arquivo de exemplo em xls.
    $colunasObrigatorias = [
        "matricula",
        "nome",
        "email",
        "celular",
        "situacao"
    ];

    try {
        //faz os bagulho da biblioteca ali, passando o arquivo que foi inserido e tals
        $spreadsheet = IOFactory::load($arquivo);
        $sheet = $spreadsheet->getActiveSheet();

        $headerRow = $sheet->getRowIterator(1, 1)->current();
        $cellIterator = $headerRow->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        //Define e e pega os valores para o array do cabeçalho
        $cabecalho = [];
        foreach ($cellIterator as $cell) {
            $cabecalho[] = strtolower(trim($cell->getValue()));
        }

        //Compara se está igual ao que deveria estar, se não estiver, para e mostra erro, voltando para a tela de importação
        if ($cabecalho !== $colunasObrigatorias) {
            $_SESSION['message'] = 'ERRO: Arquivo Excel fora dos padrões.';
            header("Location: importarDados.php");
            die;
        }

        //pega as celulas a partir da linha 2 (depois do cabeçalho)
        foreach ($sheet->getRowIterator(2) as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            //Define um array para as linhas, que nem no cabeçalho
            $linha = [];
            foreach ($cellIterator as $cell) {
                $linha[] = $cell->getValue();
            }

            //lista cada celula para uma variavel ali
            list($matricula, $nome, $email, $celular, $situacao) = $linha;

            //Precisa adicionar verificação se o aluno já existe ou não
            //Deine o sql para está linha
            $sql = "INSERT INTO alunos (matricula, nome, email, celular, aprovado_oab)  
                VALUES ('$matricula', '$nome', '$email', '$celular', '$situacao')";

            //Tenta a conexão, se for, aumenta uma linha inserida, se não mostra erro, encerra conexão e volta para página de importação
            if ($conn->query($sql) === TRUE) {
                $qtdInserida++;
            } else {
                $_SESSION['message'] = "Erro ao importar dados. " . $qtdInserida . " Alunos inseridos";
                header("Location: importarDados.php");
                $conn->close();
                exit;
            }
        }

        //Depois de tudo, se cair aqui vai ter inserido corretamente. Registra o log e a mensagem de importação bem sucedida + a quantidade de importações feitas.
        registraLog("Importação de dados", $_SESSION['nome'], $nomeArquivo);
        $_SESSION['message'] = 'Importado com Sucesso: ' . $qtdInserida . " Alunos inseridos";
        header("Location: importarDados.php");
        $conn->close();
        exit;
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
?>