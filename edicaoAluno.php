<?php
    include 'conexao.php';

    //Se o id estiver setado, faz os bagulho
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = $_GET["id"];

        //Sql que faz um select a partir do ID que foi passado pelo get do href lá
        $sql = "SELECT * FROM alunos WHERE id = $id";

        //Pega o resultado
        $resultado = mysqli_query($conn, $sql);

        //Se deu certo, define a variavel aluno como o resultado, se não, só mostra que não encontrou
        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $aluno = mysqli_fetch_assoc($resultado);
        } else {
            echo "Aluno não encontrado.";
            exit;
        }
    }

    //Fecha a conexão
    $conn->close();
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
    <title>Editar Alunos</title>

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

        .responsive-title {
            font-size: clamp(18px, 2vw, 40px) !important;
        }
    </style>

</head>
<body>
    <!-- Navbar superior com logo do site e botão de menu -->
    <div class="navbar-fixed">
        <nav class="blue-grey darken-6 z-depth-2">
            <div class="nav-wrapper">
                <a href="edicaoAluno.php" class="brand-logo center responsive-title">Editar Aluno</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
    <?php include "sidebar.php"; ?>

    <!-- Conteúdo Principal -->
    <main class="container" style="margin-top: 40px;">
        <div class="grey lighten-3" style="border-radius: 10px; padding: 10px;">
            <h2 class="center blue-grey-text darken-6">Editar</h2>
            <form action="editar.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <!-- Campos de edição que o valor de cada campo é colocado a partir do sql de antes lá que está no $aluno -->

                    <div class="input-field col s12 m6 l6">
                        <input type="text" id="matricula" name="matricula" value="<?= isset($aluno['matricula']) ? $aluno['matricula'] : 0 ?>" required>
                        <label for="matricula">Matricula</label>
                    </div>

                    <div class="input-field col s12 m6 l6">
                        <input type="tel" id="celular" name="celular" pattern="^\(?\d{2}\)?\s?9?\s?\d{4}-?\d{4}$" value="<?= isset($aluno['celular']) ? $aluno['celular'] : 0 ?>">
                        <label for="celular">Telefone</label>
                    </div>

                </div>

                <div class="row">
                    <div class="input-field col s12 m12 l12">
                        <input type="text" id="nome" name="nome" value="<?= isset($aluno['nome']) ? $aluno['nome'] : '' ?>" required>
                        <label for="nome">Nome</label>
                    </div>
                </div>

                <div class="row">
                    <div class="input-field col s12 m12 l12">
                        <input type="text" id="email" name="email" value="<?= isset($aluno['email']) ? $aluno['email'] : '' ?>">
                        <label for="email">E-mail</label>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12 m6 l3">
                        <label for="situacao">Situação</label>
                        <select id="situacao" name="situacao" required>
                            <option value="" disabled>Escolha a situação</option>
                            <option value="Aprovado" <?= (isset($aluno['aprovado_oab']) && $aluno['aprovado_oab'] == 'Ap') ? 'selected' : '' ?>>Aprovado</option>
                            <option value="Pendente" <?= ($aluno['aprovado_oab'] != 's') ? 'selected' : '' ?>>Pendente</option>
                        </select>
                    </div>

                    <div class="file-field input-field col s12 m10 l7">
                        <div class="btn-large waves-effect waves-light blue lighten-2">
                            <i class="material-icons left">cloud_upload</i>
                            <span>Selecionar Arquivo</span>
                            <input type="file" id="doc" name="doc">
                        </div>

                        <div class="file-path-wrapper">
                            <input class="file-path validate" id="teste" type="text" placeholder="Nenhum arquivo selecionado" value="<?= isset($aluno['doc_oab']) ? $aluno['doc_oab'] : '' ?>">
                        </div>
                    </div>
                
                </div>

                <div class="row">
                    <button type="submit" class="btn right waves-effect waves-light">Enviar</button>
                    <a href="gestaoAlunos.php" class="btn right red waves-effect waves-light" style="margin-right: 10px;">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>

    <!-- Script para iniciar as labels flutuantes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        M.updateTextFields();
        });
    </script>

    <!-- Sinceramente nem lembro mais pra que serve isso, não comentei antes e esqueci, mas faz alguma coisa ai -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        var elems = document.querySelectorAll('select');
        M.FormSelect.init(elems);
        });
    </script>
</body>
</html>