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
    <title>Comunicação</title>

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
            font-size: clamp(20px, 2vw, 40px) !important;
        }
    </style>

</head>
<body>
    <!-- Navbar superior com logo do site e botão de menu -->
    <div class="navbar-fixed">
        <nav class="blue-grey darken-6 z-depth-2">
            <div class="nav-wrapper">
                <a href="comunicacao.php" class="brand-logo center responsive-title">Comunicação</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <?php include 'sidebar.php' ?>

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
        <div class="grey lighten-3 row" style="border-radius: 10px; padding: 20px">
            <h2 class="margem center blue-grey-text text-darken-6">Comunicação</h2>
            <form action="sender.php" method="POST">
                <div class="row">

                    <div class="input-field col s12 m6 l6">
                        <input type="text" id="remetente" name="remetente" value="<?= $_SESSION['email']; ?>" readonly>
                        <label for="remetente">Remetente</label>
                    </div>

                    <div class="input-field col s12 m6 l6">
                        <input type="text" id="destinatario" name="destinatario" required>
                        <label for="destinatario">Destinatário</label>
                    </div>

                </div>

                <div class="row">

                    <div class="input-field col s12 m12 l12">
                        <input type="text" id="assunto" name="assunto" required>
                        <label for="assunto">Assunto</label>
                    </div>

                </div>

                <div class="row">

                    <div class="input-field col s12 m12 l12">
                        <textarea id="mensagem" name="mensagem" class="materialize-textarea" style="height: 300px;" required></textarea>
                        <label for="mensagem">Mensagem</label>
                    </div>

                </div>

                <div class="row">

                    <div class="col s12 m6 l3">
                        <label for="status">Enviar Agora</label>
                        <select id="status" name="status" required>
                            <option value="" disabled>Enviar imediatamente?</option>
                            <option value="e">Sim</option>
                            <option value="n">Não</option>
                        </select>
                    </div>

                </div>

                <div class="row">
                    <button type="submit" class="btn right waves-effect waves-light">Enviar</button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'footer.php' ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('select');
            M.FormSelect.init(elems);
        });
    </script>
</body>
</html>