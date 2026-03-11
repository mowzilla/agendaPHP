<?php 
    namespace Projeto\view;
    require_once("../model/Pessoa.php");//Chamando o arquivo
    use Projeto\model\Pessoa;//Chamando a classe que está no arquivo Pessoa.php
    $pessoa = new Pessoa();//Conexão direta com um objeto vazio
?>

<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<body>
    <h1>Cadastrar Cliente</h1>
    <br><br>
    <form method="POST">
        <label>Código:</label>
        <input type="number" name="codigo" id="cadastrarInput">
        <br>
        <label>Nome:</label>
        <input type="text" name="nome" id="cadastrarInput">
        <br>
        <label>Cpf:</label>
        <input type="number" name="cpf" id="cadastrarInput">
        <br>
        <label>Telefone:</label>
        <input type="text" name="telefone" id="cadastrarInput">
        <br>
        <label>Endereço:</label>
        <input type="text" name="endereco" id="cadastrarInput">
        <br>
        <label>Status:</label>
        <input type="text" name="status" id="cadastrarInput">
        <br>

        <button type="submit">Cadastrar
            <?php 
                try{
                    $codigo = $_POST['codigo'];
                    $nome = $_POST['nome'];
                    $cpf = $_POST['cpf'];
                    $telefone = $_POST['telefone'];
                    $endereco = $_POST['endereco'];
                    $status = $_POST['status'];
                    //instanciar a variável pessoa com dados
                    $pessoa = new Pessoa($codigo, $nome, $cpf, $telefone, $endereco, $status);

                }catch(Except $erro){
                    echo "Algo deu errado <br><br> $erro";
                }
            
            
            
            ?>
        </button>
        <?php 
            echo $pessoa->imprimir();
        
        ?>
    </form>
    <button><a href="index.php">Voltar</a></button>
    
</body>
</html>