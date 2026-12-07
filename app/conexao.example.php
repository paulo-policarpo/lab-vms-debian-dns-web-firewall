<?php
// Copie este arquivo para conexao.php e preencha com os seus dados.
// O conexao.php real NÃO vai para o Git (está no .gitignore).
$host = 'localhost';
$database = 'todo_app';
$usuario = 'SEU_USUARIO';
$senha = 'SUA_SENHA';

try{ // (try)tente fazer isso \catch(se falhar, pegue o erro)

    $pdo = new PDO("mysql:host=$host;dbname=$database", $usuario, $senha);//criando uma conexão via pdo, armazenando ela em uma varivavel com seus paramentros

    $pdo -> setAttribute(PDO:: ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);//(set)configurando (attr) atributo de modo de erro, (errmode) valor passado para o atributo modo de erro, podendo lançar exeção quando der erro.

}catch(PDOException $e){//catch captura erro através do pdoexception com as informaçoes de erro e grava no $e

    die('Erro na conexão: '. $e -> getMessage());//die para a execução do script e imprime mensagem usando o $e (get)pega a mensagem de texto desse erro
}
?>
