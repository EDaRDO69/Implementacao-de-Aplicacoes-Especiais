<?php
    include "conexao.php";
    
    date_default_timezone_set('America/Sao_Paulo');

    $cont = 0;

    //Pesquisar
    if(!empty($_POST['pesquisa']) )
    {
        $nome = $_POST['pesquisa'];
        $buscar = $_POST['buscar'];
    }
    else
    {
        $nome = "";
        $buscar = "";
    }

    $sql = "SELECT id, matricula, nome, email, celular, aprovado_oab, doc_oab FROM alunos";

    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <title>Tabela</title>

    <style>
        body {
            font-size: 14px;
        }

        table, th, td {
            border: 1px solid #8b8585ff; /* Sets a 1px solid black border */
        }
        
        table {
            border-collapse: collapse; /* Collapses borders into a single line */
            width: 100%; /* Optional: Sets table width */
        }

        .blue-grey.darken-6 {
            background-color: #527d94 !important;
        }
    </style>

</head>
<body>
    <main>
        <div style="text-align: center;">
            <h2>Relatório Alunos Cadastrados</h2>
            <p>Data: <?php echo date('d/m/y') ?></p>
            <div>
                <div style="width: 98%; margin: auto;">
                    <table style="border: 1px;">
                        <thead class="blue-grey darken-6" style="color: #ffff;">
                            <tr>
                                <th>Matrícula</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Celular</th>
                                <th>Situação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td>' . $row['matricula'] . '</td>';
                                        echo '<td>' . $row['nome'] . '</td>';
                                        echo '<td>' . $row['email'] . '</td>';
                                        echo '<td>' . $row['celular'] . '</td>';
                                        echo '<td>' . ($row['aprovado_oab'] == "s" ? "Aprovado" : ($row['aprovado_oab'] == "n" ? "Reprovado" : "")) . '</td>';
                                        echo '</tr>';
                                        $cont++;
                                    }
                                }
                                $conn->close();
                            ?>
                        </tbody>
                        <tfoot class="blue-grey darken-6" style="color: #ffff;">
                            <td colspan="7" class="right-align"><h6>Total de Alunos: <?php echo $cont ?></h6></td>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>