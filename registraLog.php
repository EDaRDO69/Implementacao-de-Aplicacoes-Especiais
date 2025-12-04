<?php
    //Define o horário como o do brasil
    date_default_timezone_set('America/Sao_Paulo');

    //Função para registrar os logs, recebendo qual ação foi feita e quem fez
    function registraLog($acao, $usuario, $doc) {
        //Caminho do arquivo
        $arquivo = __DIR__ . '/logs/logs.txt';

        //Se o arquivo não existir, cria um novo vazio
        if (!file_exists($arquivo)) {
            file_put_contents($arquivo, "");
        }

        //Define a data com a data atual
        $data = date("d/m/y H:i:s");

        //Define o que vai ter em cada linha
        $row = "$acao | $usuario | $data | $doc" . PHP_EOL;

        //Coloca a linha no arquivo
        file_put_contents($arquivo, $row, FILE_APPEND);
    }
?>