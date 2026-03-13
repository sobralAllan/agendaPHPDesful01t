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
    <title>Cadastrar Endereco</title>
</head>
<body>
    <h1>Cadastrar Endereço</h1>
    <form method="POST">
        <label>Código </label>
        <input type="number" name="codigo" id="codigo"/>
        <br><br>
        <label>Logradouro </label>
        <input type="text" name="logradouro" id="logradouro"/>
        <br><br>
        <label>Número </label>
        <input type="number" name="numero" id="numero"/>
        <br><br>
        <label>Complemento </label>
        <input type="text" name="complemento" id="complemento"/>
        <br><br>
        <label>Bairro </label>
        <input type="text" name="bairro" id="bairro"/>
        <br><br>
        <label>Cidade </label>
        <input type="text" name="cidade" id="cidade"/>
        <br><br>
        <label>Estado </label>
        <input type="text" name="estado" id="estado"/>
        <br><br>
        <label>Pais </label>
        <input type="text" name="pais" id="pais"/>
        <br><br>
        <label>CEP </label>
        <input type="number" name="cep" id="cep"/>
        <br><br>
        <button type="submit">Cadastrar
            <?php
                session_start();
                $codigo      = $_POST['codigo'];
                $logradouro  = $_POST['logradouro'];
                $numero      = $_POST['numero'];
                $bairro      = $_POST['bairro'];
                $complemento = $_POST['complemento'];
                $cidade      = $_POST['cidade'];
                $estado      = $_POST['estado'];
                $pais        = $_POST['pais'];
                $cep         = $_POST['cep'];
                //Chamar endereço
                $endereco = new Endereco($codigo, 
                                         $logradouro,
                                         $numero,
                                         $bairro,
                                         $complemento,
                                         $cidade,
                                         $estado,
                                         $pais,
                                         $cep);
                $_SESSION["endereco"] = $endereco;
                //Mudar para a tela de cadastrar pessoa
                header('location: cadastrarpessoa.php');
            ?>
        </button> 
        
        <button><a href="cadastrarpessoa.php">Voltar</a></button>
        <?php
            echo $endereco->imprimir();
        ?>
        
    </form>
</body>
</html>