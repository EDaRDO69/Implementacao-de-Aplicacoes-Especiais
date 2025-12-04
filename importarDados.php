<?php
    //Nem lembro pra que disso
    unset($diretorio);
    unset($arquivo);
    unset($nomeFinal);
    unset($caminhoCompleto);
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
    <title>Importação de Dados</title>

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
    </style>

</head>
<body>
    <!-- Navbar superior com logo do site e botão de menu -->
    <div class="navbar-fixed">
        <nav class="blue-grey darken-6 z-depth-2">
            <div class="nav-wrapper">
                <a href="importarDados.php" class="brand-logo center responsive-title">Importação de Dados</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
    <?php include 'sidebar.php' ?>

    <!-- Mostra um Toast (do Materialize) -->
    <?php if (isset($_SESSION['message'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                M.toast({html: '<?php echo $_SESSION['message']; ?>', classes: 'blue-grey darken-6 white-text'});
            });
        </script>
    <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <!-- Conteúdo Principal -->
    <main class="container" style="margin-top: 40px;">
        <div class="grey lighten-3 row" style="border-radius: 10px;">
            <h2 class="margem center blue-grey-text text-darken-6 ">Importar Dados</h2>
            <div class="container center-align" style="margin-top: 80px;">
                <form action="importar.php" method="POST" enctype="multipart/form-data">
                    <div class="card hoverable" style="padding: 30px; border-radius: 10px;">
                        <div class="file-field input-field">
                            <div class="btn-large waves-effect waves-light blue lighten-2">
                                <i class="material-icons left">cloud_upload</i>
                                <span>Selecionar Arquivo</span>
                                <input type="file" name="arquivo" id="fileInput" accept=".csv, .xls, .xlsx">
                            </div>
                            <div class="file-path-wrapper">
                                <input class="file-path validate" name="arquivo" type="text" placeholder="Nenhum arquivo selecionado">
                            </div>
                        </div>
                        <button type="submit" name="enviar" class="btn green waves-effect waves-light" style="margin-top: 20px;">
                            <i class="material-icons left">check_circle</i>
                            Importar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php' ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>
</body>
</html>