<?php
    //Dados de conexão com o banco
    $servername = "204.216.145.129";
    $user = "iea";
    $password = "iea";
    $dbName = "iea";

    //Cria a conexão, inserindo os dados
    $conn = new mysqli($servername, $user, $password, $dbName);

    //Verfica se a conexão está dando erro, se sim mostra a falha
    if($conn->connect_error)
    {
        die("Falha na conexão com o Banco de Dados: ". $conn->connect_error);
    }
?>