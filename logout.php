<?php
    //Acaba com a sessão e volta pro login
    session_start();
    session_unset();
    session_destroy();

    header("Location: login.html");
    exit;

?>