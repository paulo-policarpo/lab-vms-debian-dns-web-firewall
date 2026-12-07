<?php
require_once 'conexao.php';//função que inclui outro arquivo

    if($_SERVER['REQUEST_METHOD'] === 'POST'){//testando método de request

            if(isset($_POST['nome']) && !empty($_POST['nome'])){//verificando se existe e se tem algum valor

                $name = trim($_POST['nome']);
            }

            if(isset($_POST['email']) && !empty($_POST['email'])){

                $email = trim(strtolower($_POST['email']));
            }


            if(isset($_POST['senha']) && !empty($_POST['senha'])){

                $senha = trim($_POST['senha']);
                $hash = password_hash($senha, PASSWORD_DEFAULT);//armazenando a senha junto com um hash (password_default)
            }
            if (isset($_POST['senha']) && !empty($_POST['senha']) && isset($_POST['nome']) && !empty($_POST['nome']) && isset($_POST['email']) && !empty($_POST['email'])){

                $stmt = $pdo -> prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?,?,?)");//usando a conexão pdo o stmt(prepared statement) está preparando sql com ?

                $stmt->execute([$name,$email,$hash]);//stmt executa mandando os dados para o sql


                header('Location: login.php');
                exit;
            }
        }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro do usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <p></p>
        <form action="cadastro.php" method="post">
        <label> Nome completo:</label>
        <input type="text"
        name ='nome'
        minlength="3"
        required
        placeholder="digite seu nome completo"
        >

        <label>E-mail:</label>
        <input type="email"
        name ='email'
        required
        placeholder="digite seu e-mail de uso"
        >

        <label>senha:</label>
        <input type="password"
        name ='senha'
        required
        placeholder="digite sua senha(min 6 carcteres)"
        minlength="6" 
        >
        <button type = "submit" >Cadastrar</button>
        </form>
    </main>
</body>
</html>