<?php
    include "conexao.php";

    //Para a paginação, define o limite (quantos registros por página), página atual e o inicio das páginas
    $limite = 6;
    $paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $inicio = ($paginaAtual - 1) * $limite;

    //Define o total de registros com um sql e a partir dele e do limite descobre o total de páginas
    $totalRegistros = $conn->query("SELECT COUNT(*) as total FROM alunos")->fetch_assoc()['total'];
    $totalPaginas = ceil($totalRegistros / $limite);

    //Sql com os limites de inicio e final por página e busca
    $sql = "SELECT matricula, nome, aprovado_oab FROM alunos LIMIT $inicio, $limite";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="materialize/css/materialize.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <title>Dashboard</title>

    <style>
        body {
            background-color: #dde5eb;
            font-family: "Lora", serif;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        /* Para forçar o ícone da sidebar sempre aparecer */
        .sidenav-trigger {
            display: inline-block !important;
        }

        .margem {
            margin: 10px;
        }
        
        .dashboard-card {
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .dashboard-card i {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .dashboard-card h6 {
            font-weight: 500;
        }

        .blue-grey.darken-6 {
            background-color: #527d94 !important;
        }

        .blue-grey-text.text-darken-6 {
            color: #527d94 !important;
        }

        .blue-highlght:hover {
            background-color: #cce2f0 !important;
        }

        .responsive-title {
            font-size: clamp(24px, 2vw, 40px) !important;
        }
    </style>

</head>
<body>
    <!-- Navbar superior com logo do site e botão de menu -->
    <div class="navbar-fixed">
        <nav class="blue-grey darken-6 z-depth-2">
            <div class="nav-wrapper">
                <a href="dashboard.php" class="brand-logo center responsive-title">Dashboard</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
    <?php include 'sidebar.php' ?>

    <!-- Conteúdo Principal -->
    <main class="container" style="margin-top: 40px;">
        <div class="grey lighten-3 row" style="border-radius: 10px;">
            <!-- Navegação rápida entre as princiapis funções -->
            <h2 class="margem center blue-grey-text text-darken-6">Funções</h2>
        
            <div class="col s12 m6 l3"> <!-- 1 por linha em telas pequenas, 2 em telas medias, 4 em tela grande -->
                <a href="gestaoAlunos.php">
                    <div class="card-panel blue lighten-2 white-text center-align dashboard-card waves-effect waves-light z-depth-2" style="width: 100%; height: 100%;">
                        <i class="material-icons">people</i>
                        <h6>Tabela de Alunos</h6>
                    </div>
                </a>
            </div>

            <div class="col s12 m6 l3">
                <a href="importarDados.php">
                    <div class="card-panel blue lighten-2 white-text center-align dashboard-card waves-effect waves-light z-depth-2" style="width: 100%; height: 100%;">
                        <i class="material-icons">cloud_upload</i>
                        <h6>Importação de Dados</h6>
                    </div>
                </a>
            </div>

            <div class="col s12 m6 l3">
                <a href="comunicacao.php">
                    <div class="card-panel blue lighten-2 white-text center-align dashboard-card waves-effect waves-light z-depth-2" style="width: 100%; height: 100%;">
                        <i class="material-icons">message</i>
                        <h6>Comunicação</h6>
                    </div>
                </a>
            </div>

            <div class="col s12 m6 l3">
                <a href="relatorios.php">
                    <div class="card-panel blue lighten-2 white-text center-align dashboard-card waves-effect waves-light z-depth-2" style="width: 100%; height: 100%;">
                        <i class="material-icons">insert_chart</i>
                        <h6>Relatórios</h6>
                    </div>
                </a>
            </div>
        </div>

        <!-- Resumo simples em tabela e gráfico  -->
        <div class="blue-grey darken-6 row" style="border-radius: 10px;">
            <h2 class="margem center white-text">Resumo</h2>
        </div>

        <div class="row grey lighten-3" style="border-radius: 10px;">
            <div class="col s12 m6 l6 grey lighten-3" style="border-radius: 10px; padding: 10px; max-height: 600px">
                <!-- Tabela -->
                <h2 class="margem center blue-grey-text text-darken-6">Tabela</h2>

                <table class="striped grey responsive-table lighten-2 center">
                    <thead class="blue-grey darken-6 white-text">
                        <tr>
                            <th style="width: 15%;">Matrícula</th>
                            <th style="width: 70%;">Nome</th>
                            <th class="center">Situação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            //Para mostrar a tabela na tela, passa linha por linha e vai imprimindo uma tabela em html. Tem umas verificações dos aprovados ali, pra mostrar certo e não só "s" ou "Pe" ou até null
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<tr>';
                                    echo '<td>' . $row['matricula'] . '</td>';
                                    echo '<td>' . $row['nome'] . '</td>';
                                    echo '<td class="center">';
                                    if ($row['aprovado_oab'] == "s" || $row['aprovado_oab'] == "Ap") {
                                        // echo "<i class='material-icons green-text'>done</i>";
                                        echo "Aprovado";
                                    } elseif (is_null($row['aprovado_oab']) || $row['aprovado_oab'] == "Pe" || $row['aprovado_oab'] == "") {
                                        // echo "<i class='material-icons red-text'>close</i>";
                                        echo "Pendente";
                                    }
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="3" class="center-align">Nenhum resultado encontrado.</td></tr>';
                            }

                            $conn->close();
                        ?>
                    </tbody>
                </table>
                <!-- Paginação -->
                <div class="center" style="margin-top: 15px;">

                    <ul class="pagination center" style="margin-top: 20px;">
                        <?php 
                            //Paginação, setinhas para ir direto pro fim ou inicio e setinhas para avançar ou voltar 1 página por vez
                            echo '<a href="?pagina=1" class="blue-highlght"><i class="material-icons">first_page</i></a>';
                            echo '<a href="?pagina=' . ($paginaAtual > 1 ? $paginaAtual - 1 : 1) . '" class="blue-highlght"><i class="material-icons">chevron_left</i></a>';
                            echo '<a href="?pagina=' . ($paginaAtual != $totalPaginas ? $paginaAtual + 1 : $paginaAtual) . '" class="blue-highlght"><i class="material-icons">chevron_right</i></a>';
                            echo '<a href="?pagina=' . $totalPaginas . '" class="blue-highlght"><i class="material-icons">last_page</i></a>';
                        ?>
                    </ul>

                </div>
            </div>

            <div class="col s12 m6 l6 grey lighten-3" style="border-radius: 10px; padding: 10px;">
                <!-- Gráfico -->
                <h2 class="margem center blue-grey-text text-darken-6">Gráfico</h2>
                
                <div class="container">
                    <canvas id="graficoAprovacao"></canvas>
                </div>
            </div>
        </div>
    </main>

    <!-- Inclui o footer direto do php -->
    <?php include 'footer.php' ?>                  

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>

    <!-- Importa o js do Chart.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Script para plugin de datalabel para o chartJs (Para mostrar porcentagem) -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        //Pega as quantidades pendentes e aprovados do JSON do dadosGrafico.php e faz os bagulho doido ali
        fetch('dadosGrafico.php')
            .then(response => response.json())
            .then(dados => {
                const ctx = document.getElementById('graficoAprovacao').getContext('2d');

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Aprovados', 'Pendentes'],
                        datasets: [{
                            data: [dados.Aprovados, dados.Pendentes],
                            backgroundColor: ['#4CAF50', '#F44336'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            title: {
                                display: true,
                                text: 'Situação dos Egressos (OAB)'
                            },
                            datalabels: {
                                color: '#fff',
                                formatter: (value, context) => {
                                    const total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = (value / total * 100).toFixed(1); // 1 casa decimal
                                    return `${percentage}%`;
                                },
                                font: {
                                    weight: 'normal',
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            })
         .catch(error => console.error('Erro ao carregar o gráfico:', error));
    </script>
</body>
</html>