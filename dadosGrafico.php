<?php
    include 'conexao.php';

    //Define o sql que vai ser utilizado para pegar as quantidades de aprovados e pendentes que estarão no gráfico
    $sqlGrafico = "SELECT 
        SUM(CASE WHEN aprovado_oab = 's' OR aprovado_oab = 'Ap' THEN 1 ELSE 0 END) AS aprovados,
        SUM(CASE WHEN aprovado_oab IS NULL OR (aprovado_oab != 's' AND aprovado_oab != 'Ap')THEN 1 ELSE 0 END) AS pendentes
    FROM alunos";

    //Faz a busca sql e define os resultados na variavel
    $resultGrafico = $conn->query($sqlGrafico);
    $rowGrafico = $resultGrafico->fetch_assoc();

    //Retorna em JSON para utilizar no Chart.JS, definindo aprovados e pendentes a partir da busca
    echo json_encode([
        'Aprovados' => (int)$rowGrafico['aprovados'],
        'Pendentes' => (int)$rowGrafico['pendentes']
    ]);
?>