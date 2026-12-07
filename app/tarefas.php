<?php
require_once 'conexao.php';//require_once faz a conexão com meu arquivo php

session_start();//iniciando sessão//primeiro testando o método de requisição aplicado

    if(!isset($_SESSION['user_id'])){ //testando de  nada exitir na sessao do 'user_id', caso nada exista ele redireciona para a pagina de login

    header('Location: login.php');//redireciona para a página de login
    exit;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){//primeiro testando o método de requisição aplicado

        if(isset($_POST['id'])){//testando se existe algo no 'id'
        
            $id = $_POST['id'];// variavel armazenando id

            $stmt = $pdo -> prepare("DELETE  FROM tarefas WHERE id = ?");//PDO prepara a query DELETE para remover a tarefa pelo id usando prepared statement

            $stmt -> execute([$id]);//executando enviando o id a ser deletado

            header('Location: tarefas.php');//redirecionamento
            exit;

        }
    }
    if($_SERVER['REQUEST_METHOD']==='POST'){//primeiro testando o método de requisição aplicado

        if(isset($_POST['concluir_id'])){//testando se existe algo no 'concluir_id'

            $id = $_POST['concluir_id'];//armazenando o id em uma variável

            $novoStatus = $_POST['status_atual'] == 1 ? 0 : 1; // armazena o oposto do status atual,o botão check funciona como um interruptor:
            // ao clicar, se a tarefa está Concluída(1) volta para Pendente(0), e vice-versa
            // isso evita criar dois botões separados para concluir e desconcluir

            $stmt = $pdo->prepare("UPDATE tarefas SET status = ? WHERE id = ?");//PDO prepara query UPDATE para atualizar o status pelo id capturado

            $stmt->execute([$novoStatus, $id]);//executando, enviando o novo status e id

            header('Location: tarefas.php');//redirecionamento
            exit;
        }

    }
    if($_SERVER['REQUEST_METHOD']==='POST'){//primeiro testando o método de requisição aplicado

        if(isset($_POST['editar_id'])){//testando se existe algo no 'editar_id'

            $id = $_POST['editar_id'];//armazenando o id em uma variável

            $novo_nome = trim($_POST['novo_nome']);//armazenando novo nome sem espaço
            
            $stmt = $pdo->prepare("UPDATE tarefas SET nome = ? WHERE id = ?");//PDO prepara query UPDATE para atualizar o nome da tarefa pelo id

            $stmt->execute([$novo_nome, $id]);//executando, enviando o novo nome o id da tarefa
        
        
            header('Location: tarefas.php');//redirecionamento
            exit;
        }
    }
    if($_SERVER['REQUEST_METHOD'] === 'POST'){//primeiro testando o método de requisição aplicado
      
        if(isset($_POST['tarefa']) && !empty($_POST['tarefa'])){//testando se existe algo na 'tarefa' e testando se é válido

        $tarefa = trim($_POST['tarefa']);//armazenando na variável sem espaços

        $stmt = $pdo ->prepare ("INSERT INTO tarefas (usuario_id, nome) VALUES(?,?)");//PDO prepara query para inserir tarefa na lista, mandando o id do usuario e nome da tarefa

        $stmt -> execute ([$_SESSION['user_id'],$tarefa]);//executando, enviando o id do user e tarefa

        header('Location: tarefas.php');//redireicionando
        exit;

        }

    }

    $stmt = $pdo -> prepare ("SELECT * FROM tarefas WHERE usuario_id = ?");//PDO prepara query para exibir lista de tarefas do user
    
    $stmt->execute([$_SESSION['user_id']]);//executando, enviando o id do user

    $tarefas = $stmt -> fetchAll();//buscando e armazenando todo o resultado em $tarefas

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas</title>
    <link rel="stylesheet" href="style.css"><!--link css-->
</head>
<body>
    <main>
        <p>Welcome to your mini daily <strong> task page, <?= (htmlspecialchars($_SESSION['nome'])); ?> </strong></p><!--paragráfo exibindo mensagem com nome do user e proteção contra xss 
        
        (XSS -> Cross-Site Scripting é um tipo de ataque onde alguém injeta código malicioso (JavaScript) em campos de texto.)-->

        <form action="tarefas.php" method="post"><!--inicio de um formulário: action apota para onde os dados vão e o método de requisição é o post -->

        <label><strong> TASKS </strong></label><!-- label é o rótulo onde vai fica escrito TASK na page-->

        <input type="text" 
            name = "tarefa"
           required
           placeholder="Digite o nome da sua tarefa "  
           minlength="3"> <!--aqui é a caixa de entrada para adição de tasks, ela é do tipo texto, o nome é "tarefa", é obrigadotório, placeholder fica escrito dentro do caixa e por último a quantidade mínima de letras -->

        <button type = "submit" >Add</button><!--botão para adicionar a task-->

        </form><!--fim do formulário-->

<?php foreach($tarefas as $tarefa)://fazendo a varredura de todas as tarefas do user. $tarefas é o array com todas as tarefas que vieram do banco de dados e $tarefa é cada tarefa individual a cada volta do loop.
//para cada tarefa dentro de tarefas, execute o bloco:?> 

    <div class="tarefa-linha"><!-- container principal que organiza cada tarefa em linha -->

    <!-- ESQUERDA -->
        <div class="info-tarefa"> <!-- coluna esquerda: botão check, data e status da tarefa -->

            <form action="tarefas.php" method="post">

                <input type="hidden" name="concluir_id" value="<?= $tarefa['id'] ?>"><!--envia id da tarefa sem aparecer na tela -->

                <input type="hidden" name="status_atual" value="<?= $tarefa['status'] ?>"><!--envia o status atual sem aparecer na tela-->

                <button type="submit"

                    class="btn-check <?= $tarefa['status'] == 1 ? 'concluida' : '' ?>"><!--adiciona o check/concluida na tarefa se o status for 1-->

                    <?= $tarefa['status'] == 1 ? '✓' : '☐' ?><!-- exibe o símbolo correto baseado no status-->

                </button>

            </form>
    
    
        <div class="info-extra"><!--é a div que exibe a data e o status de cada tarefa -->

                <?= date('d-m-Y', strtotime($tarefa['horario'])) ?><!--formata a data do banco para o formato dia-mês-ano-->

                <br><!--quebra de linha-->

                <?= $tarefa['status'] == 1 ? 'Concluída' : 'Pendente' ?><!-- exibe o texto do status-->

        </div>
    </div>
        <!-- CENTRO -->
        <div class="nome-tarefa"><!--div para o nome de cada tarefa-->

            <?= htmlspecialchars($tarefa['nome']) ?><!--exibindo o nome de cada tarefa com preteção xss-->

        </div>

        <!-- DIREITA -->
        <div class="botoes-tarefa"><!--div dos botões de cada tarefa-->

            <!-- EDITAR -->
            <form action="tarefas.php" method="post">

                <input type="hidden" name="editar_id" value="<?= $tarefa['id'] ?>"><!--enviando id da tarefa para editar sem aparecer na tela-->

                <button type="button"
                    class="btn-editar"
                    onclick="document.getElementById('editar-<?= $tarefa['id'] ?>').style.display='block'">
                    Edit
                </button><!--class aplica css no botão edit. onclick → é um evento JavaScript que executa quando o usuário clica. o document.get...encontra o campo de texto pelo id único de cada tarefa. o style.display  muda o campo de escondido para visível-->

                <input
                    type="text"
                    name="novo_nome"
                    value="<?= htmlspecialchars($tarefa['nome']) ?>"
                    id="editar-<?= $tarefa['id'] ?>"
                    style="display:none"
                > <!-- campo de texto oculto (display:none) que aparece ao clicar em Edit. 
                    já vem preenchido com o nome atual da tarefa (value).
                    o id único garante que o JavaScript encontre o campo correto quando há várias tarefas na tela.
                    o name="novo_nome" é usado pelo PHP para capturar o novo valor digitado -->
        <!-- SALVAR -->
                <input type="hidden" name="editar_id" value="<?= $tarefa['id'] ?>"><!--eviando id da tarefa sem aparecer na tela-->

                    <button type="submit" class="btn-salvar">
                    Save
                    </button><!--botão para enviar formulário-->

            </form>
        <!-- DELETAR -->
        <form action="tarefas.php" method="post">

            <input type="hidden" name="id" value="<?= $tarefa['id'] ?>"><!-- enviando id sem aparecer na tela-->

            <button type="submit" class="btn-deletar">
            Delete
            </button><!--botão para enviar formulário-->

        </form>
    
    </div>
</div>
<?php endforeach; ?>

    <a href="logout.php">Exit</a>
    </main>
</body>
</html>

<!-- 
=======================================================
    DESENVOLVIDO POR: [Paulo Policarpo] — ADS Técnico
    DATA: Maio de 2026
=======================================================

    Foram 4 longos dias codando e esse foi meu primeiro projeto
    implementando um back-end completo! Foi uma experiência 
    enriquecedora, mesmo com vários conceitos que ainda preciso 
    entender mais, consegui colocar em prática o que aprendi 
    ao longo do meu tempo estudando T.I.
    
    Hoje me sinto realizado por dar esse pequeno 'grande' passo!

-------------------------------------------------------
    PARA MEUS COLEGAS DE SALA:

    Se esse código chegou até você, saiba:
    Se eu consegui, você também consegue!
    
    → Acredite em você!
    → Tenha dúvidas, questione sempre!
    → Desenvolva raciocínio crítico!
    → Cada linha de código é um passo à frente!

=======================================================
-->