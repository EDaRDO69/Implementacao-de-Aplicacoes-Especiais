<?php
    //Define o timezone como o do brasil
    date_default_timezone_set('America/Sao_Paulo');
    include 'registraLog.php';

    //Caminho do arquivo de log
    $arquivo = 'logs/logs.txt';

    //Se tiver selecionado para deletar, é pego através do get do href
    if(isset($_GET['delete'])) {
        //Se existir o arquivo
        if(file_exists($arquivo)) {
            //Define a data atual
            $dataAtual = new DateTime();

            //define o $logs com o que tem no txt, para percorrer com foreach e o array que será as novas linhas (as que não serão apagadas)
            $logs = file('logs/logs.txt', FILE_IGNORE_NEW_LINES);
            $novasLinhas = array();

            //Foreach para percorrer as linhas do log
            foreach($logs as $log) {
                //Lista os bagulho em variavieis
                list($acao, $usuario, $data) = explode(" | ", $log);

                //Define a data do log
                $dataLog = DateTime::createFromFormat('d/m/y H:i:s', $data);
                if(!$dataLog) continue;

                //Compara a data do log com a atual e pega quantos dias de diferença deu
                $dias = $dataAtual->diff($dataLog)->days;

                //Se a quantidade de dias for menor ou igual a N, insere a linha na $novasLinhas[]
                if($dias <= 7) {
                    $novasLinhas[] = $log;
                }
            }
            //Colaca no arquivo o $novasLinhas[]
            file_put_contents($arquivo, implode(PHP_EOL, $novasLinhas) . PHP_EOL);

            //Mensagens
            $_SESSION['message'] = "Logs com mais de 7 dias deletados com sucesso.";
        } else {
            $_SESSION['message'] = "Arquivo de log não encontrado.";
        }
    }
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
    <title>Regisro de Logs</title>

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
                <a href="logs.php" class="brand-logo center responsive-title">Registro de Logs</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <!-- Mostra um Toats (do Materialize) -->
    <?php if (isset($_SESSION['message'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                M.toast({html: '<?php echo $_SESSION['message']; ?>', classes: 'blue-grey darken-6 white-text'});
            });
        </script>
    <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
    <?php include "sidebar.php"; ?>

    <!-- Conteúdo Principal -->
    <main class="container" style="margin-top: 40px;">
        <div class="grey lighten-3 row" style="border-radius: 10px; padding: 10px;">
            <div>
                <h2 class="center blue-grey-text darken-6">Logs</h2>
                <div class="center-align" style="width: 98%; margin: auto;">
                    <!-- Tabela de logs -->
                    <table class="striped grey responsive-table lighten-2 center">
                        <thead class="blue-grey darken-6 white-text">

                            <tr>
                                <th>Função</th>
                                <th>Usuário</th>
                                <th width=150>Data</th>
                                <th class='center'>Documento</th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php
                                //Se não existir o arquivo, mostra na tabela que nada foi encontrado, se não, mostra os logs
                                if(!file_exists('logs/logs.txt')) {
                                    echo "<tr>
                                            <td colspan='3' class='center'>Nenhum Registro Foi Encontrado</td>
                                          </tr>";
                                } else {
                                    $logs = file('logs/logs.txt', FILE_IGNORE_NEW_LINES);

                                    foreach($logs as $log) {
                                        list($acao, $usuario, $data, $documento) = explode(" | ", $log);
                                        echo "<tr>
                                                <td>$acao</td>
                                                <td>$usuario</td>
                                                <td>$data</td>
                                                <td class='center'>$documento</td>
                                            </tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="row" style="width: 98%; margin-top: 10px;">
                    <form action="logs.php" method="GET">
                        <a href="logs.php?delete=1" class="btn red right waves-effect waves-light">
                            <i class="material-icons left">delete</i> Apagar Log
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>
</body>
</html>