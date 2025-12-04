<?php
    include "conexao.php";

    //Para a paginação, define o limite (quantos registros por página), página atual e o inicio das páginas
    $limite = 20;
    $paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
    $inicio = ($paginaAtual - 1) * $limite;

    //Define o total de registros com um sql e a partir dele e do limite descobre o total de páginas
    $totalRegistros = $conn->query("SELECT COUNT(*) as total FROM alunos")->fetch_assoc()['total'];    
    $totalPaginas = ceil($totalRegistros / $limite);

    //Pesquisar, caso o campo não esteja vazio, define  os bagulho pra filtrar, caso esteja vai definir como vazio
    if(!empty($_POST['pesquisa'])) {
        $nome   = $_POST['pesquisa'];
        $buscar = $_POST['buscar'];
    } else {
        $nome = "";
        $buscar = "";
    }

    //Sql base
    $sql = "SELECT id, matricula, nome, email, celular, aprovado_oab, doc_oab FROM alunos";

    //Para agrupar os filtros e colocá-los de uma vez só
    $filtro = [];

    //Filtro por nome
    if (!empty($nome)) {
        $filtro[] = "nome LIKE '$nome%'";
    }

    //Filtro aprovados
    if (!empty($_POST['aprovados'])) {
        $filtro[] = "(aprovado_oab = 'Ap' OR aprovado_oab = 's')";
    }

    //Filtro pendentes
    if (!empty($_POST['pendentes'])) {
        $filtro[] = "(aprovado_oab = 'Pe' OR aprovado_oab IS NULL)";
    }

    //se o filtro não estiver vazio, mete no sql
    if (!empty($filtro)) {
        $sql .= " WHERE " . implode(" AND ", $filtro);
    }

    //Os bagulho de limite da paginação lá
    $sql .= " LIMIT $inicio, $limite";

    //Faz a pesquisa em si e coloca no resultado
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
    <title>Gestão de Alunos</title>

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
            font-size: clamp(16px, 2vw, 40px) !important;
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
                <a href="gestaoAlunos.html" class="brand-logo center responsive-title">Gestão de Alunos</a>
                <a href="#" data-target="slide-out" class="sidenav-trigger left"><i class="material-icons">menu</i></a>
            </div>
        </nav>
    </div>

    <!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
    <?php include "sidebar.php"; ?>

    <!-- Mostrar um Toast (do materialize CSS) -->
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
        <div class="grey lighten-3 row" style="border-radius: 10px; padding: 10px;">
            <form action="gestaoAlunos.php" method="POST">
                <div>
                    <!-- Filtros e botões -->
                    <input type="text" name="pesquisa" placeholder="Pesquisar Nome" class="grey lighten-5" style="width: 30%; margin-top: 20px; margin-left: 10px;">

                    <label style="margin-left: 10px; margin-right: 10px;">
                        <input type="checkbox" id="aprovados" name="aprovados" value="1"/>
                        <span>Aprovados</span>
                    </label>

                    <label style="margin-left: 10px; margin-right: 10px;">
                        <input type="checkbox" id="pendentes" name="pendentes" value="1"/>
                        <span>Pendentes</span>
                    </label>

                    <button type="submit" name="buscar" class="btn green lighten-2 white-text waves-effect waves-light"><i class="material-icons">search</i></button>

                    <a href="inserirAluno.php" class="btn blue lighten-2 white-text waves-effect waves-light" style="margin-left: 5px;">Inserir</a>
                    <a href="exportarTabela.php" class="btn blue-grey white-text waves-effect waves-light" style="margin-left: 5px;">PDF</a>

                    <div class="center-align" style="width: 98%; margin: auto;">
                        <!-- Tabela -->
                        <table class="striped grey responsive-table lighten-2 center">
                            <thead class="blue-grey darken-6 white-text">

                                <tr>
                                    <th>Matrícula</th>
                                    <th>Nome</th>
                                    <th>E-mail</th>
                                    <th>Celular</th>
                                    <th>Situação</th>
                                    <th>Documento</th>
                                    <th class="center">Opções</th>
                                </tr>

                            </thead>
                            <tbody>

                                <?php
                                    //Para mostrar a tabela na tela, passa linha por linha e vai imprimindo uma tabela em html. Tem umas verificações dos aprovados/pendentes ali, pra mostrar certo e não só "s" ou "Pe" ou até null
                                    //Na penultima coluna tem um href que leva para o php de baixar os arquivos com o id do selecionado
                                    //E na última coluna tem os botões para edição e exclusão
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td>' . $row['matricula'] . '</td>';
                                            echo '<td>' . $row['nome'] . '</td>';
                                            echo '<td>' . $row['email'] . '</td>';
                                            echo '<td>' . $row['celular'] . '</td>';
                                            echo '<td>';
                                                if ($row['aprovado_oab'] == "s" || $row['aprovado_oab'] == "Ap") {
                                                    echo "<i class='material-icons green-text'>done</i>";
                                                } elseif (is_null($row['aprovado_oab']) || $row['aprovado_oab'] == "Pe") {
                                                    echo "<i class='material-icons red-text'>close</i>";
                                                }
                                            echo '</td>';
                                            echo '<td>';
                                                if(!is_null($row['doc_oab']) && $row['doc_oab'] != "") {
                                                    echo "<a href='baixarArquivo.php?arquivo=" . $row['doc_oab'] . "&nome=" . $row['nome'] . "'>Baixar Arquivo</a>";
                                                } else {
                                                    echo "";
                                                }
                                            echo '</td>';
                                            echo '<td class="center">';
                                            echo '<a href="edicaoAluno.php?id=' . $row["id"] . '" class="btn-floating waves-effect waves-light"><i class="material-icons">edit</i></a>';
                                            echo '<a href="deletar.php?id=' . $row["id"] . '"class="btn-floating waves-effect waves-light" style="margin-left: 5px;" onclick="return confirm(\'Tem certeza que deseja deletar este registro?\');"><i class="material-icons">delete</i></a>';
                                            echo '</td>';
                                            echo '</tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="7" class="center-align">Nenhum resultado encontrado.</td></tr>';
                                    }

                                    $conn->close();
                                ?>

                            </tbody>
                            <tfoot class="blue-grey darken-6 white-text">
                                <td colspan="7" class="right-align"><h6>Total de Alunos: <?php echo $totalRegistros ?></h6></td>
                            </tfoot>
                        </table>
                        <!-- Paginação -->
                        <div class="center" style="margin-top: 15px;">

                            <ul class="pagination center" style="margin-top: 20px;">
                                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                                    <li class="<?= ($i == $paginaAtual) ? 'active grey lighten-2 waves-effect' : 'waves-effect'; ?>" >
                                        <a href="?pagina=<?= $i ?>" class="blue-grey-text darken-6"><?= $i ?></a>
                                    </li>
                                <?php endfor;?>
                            </ul>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <!-- Importa o js do materialize -->
    <script src="materialize/js/materialize.min.js"></script>
</body>
</html>