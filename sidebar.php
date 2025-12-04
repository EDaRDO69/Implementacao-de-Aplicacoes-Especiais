<?php

    session_start();

?>
   
<!-- Sidebar na esquerda da tela que abre se clicar no icone na navbar superior -->
<ul id="slide-out" class="sidenav" style="background-color: #dde5eb;">
    <div class="blue-grey darken-6">
        <a href="#"><img class="circle margem" src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Imagem de Perdil de Usuário" style="width: 15%;"></a><br>
        <a href="#"><span class="white-text name margem"><?= $_SESSION['nome']; ?></span></a><br>
        <a href="#"><span class="white-text email margem"><?= $_SESSION['email']; ?></span></a>
    </div>
    <li class="blue-highlght"><a href="dashboard.php"><i class="material-icons">dashboard</i>Dashboard</a></li>
    <li>
        <ul class="collapsible collapsible-accordion">
            <li>
                <a class="collapsible-header blue-highlght"><i class="material-icons" style="margin-left:16px">people</i>Gestão de Alunos<i class="material-icons right">arrow_drop_down</i></a>
                <div class="collapsible-body">
                    <ul style="background-color: #dde5eb;">
                        <li class="blue-highlght"><a href="gestaoAlunos.php"><i class="material-icons" style="margin-left: 20px;">people</i>Tabela de Alunos</a></li>
                        <li class="blue-highlght"><a href="inserirAluno.php"><i class="material-icons" style="margin-left: 20px;">people</i>Inserir Aluno</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </li>
    <li class="blue-highlght"><a href="importarDados.php"><i class="material-icons">cloud_upload</i>Importação de Dados</a></li>
    <li class="blue-highlght"><a href="comunicacao.php"><i class="material-icons">message</i>Comunicação</a></li>
    <li class="blue-highlght"><a href="relatorios.php"><i class="material-icons">insert_chart</i>Relatórios</a></li>
    <li class="blue-highlght"><a href="logs.php"><i class="material-icons">insert_drive_file</i>Logs</a></li>
    <li><a class="subheader">Conta</a></li>
    <li class="blue-highlght"><a href="logout.php"><i class="material-icons">exit_to_app</i>Sair</a></li>
</ul>

<!-- Script para a sidebar funcionar -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        //Faz que a sidenav apareça quando clicar
        var elems = document.querySelectorAll('.sidenav');
        var instances = M.Sidenav.init(elems);

        //Faz que os subitens apareçam
        var collapsibles = document.querySelectorAll('.collapsible');
        M.Collapsible.init(collapsibles);
    });
</script>