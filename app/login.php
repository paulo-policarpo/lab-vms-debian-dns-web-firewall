<?php 
require_once 'conexao.php';//função que chama o arquivo do databse
session_start();//iniciando a sessão

if($_SERVER['REQUEST_METHOD'] === 'POST'){//conferindo requisição post
    
    if(isset($_POST['email']) && !empty($_POST['email'])){//verificando se existe e não está vazio

        $email = trim(strtolower($_POST['email']));//armazenando o email sem espaços e tudo minusculo
    }


    if(isset($_POST['senha']) && !empty($_POST['senha'])){

        $senha = trim($_POST['senha']);
      
    }
    $stmt = $pdo -> prepare("SELECT * FROM usuarios WHERE email = ?");//preparando query sql
    
    $stmt->execute ([$email]);//executa a query passando o email como valor para o ?

    $usuario = $stmt->fetch();//pega o resultado da busca e armazena em $usuario. Se o email não existir no banco, retorna false

    if($usuario && password_verify($senha, $usuario['senha'])){//verifica duas coisas:usuário foi encontrado no banco? a senha digitada confere com o hash salvo?
        
        session_regenerate_id(true);//gera um novo ID de sessão para evitar roubo de sessão

        $_SESSION['user_id'] = $usuario['id'];// armazena os dados do usuário na sessão para usar nas próximas páginas
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['email'] = $usuario['email'];

        header('Location: tarefas.php');//redireciona para a página de tarefas
        exit;
    }else{

        $erro = "login e/ou senha incorreto(s) tente novamente!";//se falhar, armazena a mensagem de erro para exibir no HTML
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <form action="login.php" method="post">
        <label> E-mail:</label>
        <input type="email"
        name ='email'
        required
        placeholder="digite seu login"
        >
        <label>senha:</label>
        <input type="password"
        name ='senha'
        required
        placeholder="digite sua senha"
        minlength="6" 
        >
        <button type = "submit" >Enviar</button>

      <?php if(isset($erro)): ?>
        <p><?= $erro ?></p>
    <?php endif; ?>
        </form>
    </main>
</body>
</html>