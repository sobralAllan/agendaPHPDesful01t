<?php
    namespace Projeto\view;
    require_once("../model/Pessoa.php");//Chamando o arquivo
    require_once("../model/Endereco.php");
    use Projeto\model\Pessoa;//Chamando a classe que está no arquivo pessoa.php
    use Projeto\model\Endereco;
    //Instanciar uma variável da classe pessoa
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Pessoa</title>
</head>
<body>
    <h1>Cadastrar Cliente</h1>
    <br><br>
    <form method="POST">
        <label>Código: </label>
        <input type="number" name="codigo" id="codigo"/>
        <br>
        <label>Nome: </label>
        <input type="text" name="nome" id="nome"/>
        <br>
        <label>CPF: </label>
        <input type="number" name="cpf" id="cpf"/>
        <br>
        <label>Telefone: </label>
        <input type="text" name="telefone" id="telefone"/>
        <br>
        <label>Status: </label>
        <input type="text" name="status" id="status"/>
        <br>

        <button type="submit">Cadastrar
            <?php
                try{
                    
                    $codigo   = $_POST['codigo'];
                    $nome     = $_POST['nome'];
                    $cpf      = $_POST['cpf'];
                    $telefone = $_POST['telefone'];
                    $status   = $_POST['status'];
                
                    
                    session_start();

                    $pessoa = new Pessoa($codigo, $nome, $cpf, $telefone, $_SESSION['endereco'], $status);
                    
                }catch(Except $erro){
                    echo "Algo deu errado!!! <br><br> $erro";
                }
            ?> 
        </button>
        <?php
            echo $pessoa->imprimir();
        ?>
    </form>
    <button><a href="cadastrarEndereco.php">Cadastrar Endereço</a></button>
    <button><a href="index.php">Voltar</a></button>

</body>
</html>
