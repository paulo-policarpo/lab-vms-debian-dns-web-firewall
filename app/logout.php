<?php 
session_start();//inicando sessão
session_destroy();//encerrando sessão
header('Location: login.php');//redirecionando usuário para tela de login
    exit;
?>