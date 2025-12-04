<?php
    // Conexão com o banco
    include 'conexao.php';

    // Total de alunos aprovados
    $sqlQtdAprovados = "SELECT COUNT(*) AS totalAprovados FROM alunos WHERE aprovado_oab IN ('s', 'Ap')";
    $resultAprovados = $conn->query($sqlQtdAprovados);
    $totalAprovados = $resultAprovados->fetch_assoc()['totalAprovados'];

    // Total de alunos pendentes (não aprovados ou NULL)
    $sqlQtdPendentes = "SELECT COUNT(*) AS totalPendentes FROM alunos WHERE aprovado_oab IS NULL OR (aprovado_oab NOT IN ('s', 'Ap'))";
    $resultPendentes = $conn->query($sqlQtdPendentes);
    $totalPendentes = $resultPendentes->fetch_assoc()['totalPendentes'];

    // Total geral
    $totalGeral = $totalAprovados + $totalPendentes;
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
    <title>Relatórios</title>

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

        .blue-grey.darken-6 {
            background-color: #527d94 !important;
        }

        .responsive-title {
            font-size: clamp(18px, 2vw, 40px) !important;
        }

        .responsive-text {
            font-size: clamp(40px, 2vw, 70px) !important;
        }

        .blue-highlght:hover {
            background-color: #cce2f0 !important;
        }

        .responsive-card {
            max-width: 400px;
            width: 100%;
            margin: 0 auto;
            margin-bottom: 10px;
        }

        .div-size {
            min-height: 500px !important;
        }

        @media screen and (max-width: 600px) {
            .div-size {
                min-height: 800px !important;
            }
        }
    </style>

</head>
<body>
    <!-- Navbar superior com logo do site e botão de menu -->
    <div class="navbar-fixed">
        <nav class="blue-grey darken-6">
            <div class="nav-wrapper">
                <a href="relatorios.php" class="brand-logo center responsive-title">Relatórios</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>
    
    <?php include 'sidebar.php' ?>

    <!--relatório-->
    <main class="container" style="margin-top: 40px; margin-bottom: 40px;">
        <div class="col s12 m6 l6 grey lighten-3" style="border-radius: 10px; padding: 10px;">
            <h2 class="center blue-grey-text darken-6 responsive-text">Situação Alunos (OAB)</h2>

            <ul id="tabs-swipe-demo" class="tabs">
                <li class="tab col s3"><a href="#test-swipe-1" class="active">Relatório Geral</a></li>
                <!-- <li class="tab col s3"><a href="#test-swipe-2">Relatório Aprovados</a></li>
                <li class="tab col s3"><a href="#test-swipe-3">Relatório Pendentes</a></li> -->
            </ul>

            <div id="test-swipe-1" class="active col s12 white div-size" style="border-radius: 10px; padding: 20px;">
                <div class="row" style="width: 100%;">
                    <div class="center col s12 m6 l6">
                        <h5 class="blue-grey-text text-darken-6">Resumo Geral</h5>
                        <a href="gestaoAlunos.php">
                            <div class="card blue-grey darken-1 responsive-card">
                                <div class="card-content white-text">
                                    <span class="card-title" style="font-size: 20px;">Total de alunos cadastrados</span>
                                    <p style="font-size: 25px;"><?= $totalGeral ?></p>
                                </div>
                            </div>
                        </a>

                        <a href="gestaoAlunos.php?aprovados=1">
                            <div class="card green darken-1 responsive-card">
                                <div class="card-content white-text">
                                    <span class="card-title" style="font-size: 20px;">Aprovados na OAB</span>
                                    <p style="font-size: 25px;"><?= $totalAprovados ?></p>
                                </div>
                            </div>
                        </a>

                        <a href="gestaoAlunos.php?pendentes=1">
                            <div class="card grey darken-1 responsive-card">
                                <div class="card-content white-text">
                                    <span class="card-title" style="font-size: 20px;">Pendentes</span>
                                    <p style="font-size: 25px;"><?= $totalPendentes ?></p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col s12 m6 l6" style="border-radius: 10px; padding: 10px;">
                        <!-- <h2 class="margem center blue-grey-text text-darken-6">Gráfico</h2> -->
                        <div class="container">
                            <canvas id="graficoAprovacao" width="10" height="10"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row" style="width: 100%;">
                    
                </div>
            </div>

            <!-- <div id="test-swipe-2" class="col s12 white" style="padding: 20px; min-height: 500px;"></div>
            <div id="test-swipe-3" class="col s12 white" style="padding: 20px; min-height: 500px;">Test 3</div> -->
        </div>
    </main>

    <?php include 'footer.php' ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>

    <!-- Para as Tabs funcionarem corretamente -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        var el = document.querySelectorAll('.tabs');
        M.Tabs.init(el, {
            swipeable: true
        });
        });
    </script>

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