<?php 
    namespace Projeto\view;
    require_once("../model/Pessoa.php");//Chamando o arquivo
    require_once("../model/Endereco.php");
    use Projeto\model\Pessoa;//Chamando a classe que está no arquivo Pessoa.php
    use Projeto\model\Endereco;//Chamando a classe que está no arquivo Endereco.php
    //$pessoa = new Pessoa();//Conexão direta com um objeto vazio
?>

<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Cadastrar Pessoa</title>
</head>
<body>
    <h1>Cadastrar Cliente</h1>
    <br><br>
    <div class="formCadastrarPessoa">
        <form method="POST">
            <label>Código:</label>
            <br>
            <input type="number" name="codigo" id="cadastrarInput">
            <br><br>
            <label>Nome:</label>
            <br>
            <input type="text" name="nome" id="cadastrarInput">
            <br><br>
            <label>Cpf:</label>
            <br>
            <input type="number" name="cpf" id="cadastrarInput">
            <br><br>
            <label>Telefone:</label>
            <br>
            <input type="text" name="telefone" id="cadastrarInput">
            <br><br>
            <label>Status:</label>
            <br>
            <input type="text" name="status" id="cadastrarInput">
            <br><br>
            <label for="">Logradouro: </label>
            <input type="text" name="logradouro" id="cadastrarInput">
            <br><br>
            <label for="">Número: </label>
            <input type="number" name="number" id="cadastrarInput">
            <br><br>
            <label for="">Bairro: </label>
            <input type="text" name="bairro" id="cadastrarInput">
            <br><br>
            <label for="">Cep: </label>
            <input type="number" name="cep" id="cadastrarInput">
            <br><br>
            <label for="">Complemento: </label>
            <input type="text" name="complemento" id="cadastrarInput">
            <br><br>
            <label for="">Cidade: </label>
            <input type="text" name="cidade" id="cadastrarInput">
            <br><br>
            <label for="">Estado: </label>
            <input type="text" name="estado" id="cadastrarInput">
            <br><br>
            <label for="">Pais: </label>
            <input type="text" name="pais" id="cadastrarInput">
            <br><br>

            <button type="submit">Cadastrar
                <?php 
                    try{
                        $codigo = $_POST['codigo'];
                        $nome = $_POST['nome'];
                        $cpf = $_POST['cpf'];
                        $telefone = $_POST['telefone'];
                        $status = $_POST['status'];
                        $logradouro = $_POST['logradouro'];
                        $numero = $_POST['number'];
                        $bairro = $_POST['bairro'];
                        $cep = $_POST['cep'];
                        $complemento = $_POST['complemento'];
                        $cidade = $_POST['cidade'];
                        $estado = $_POST['estado'];
                        $pais = $_POST['pais'];
                        //instanciar a variável pessoa com dados
                        $endereco = new Endereco($codigo, $logradouro, $numero, $bairro, $cep, $complemento, $cidade, $estado, $pais);
                        $pessoa = new Pessoa($codigo, $nome, $cpf, $telefone, $endereco, $status);

                    }catch(Except $erro){
                        echo "Algo deu errado <br><br> $erro";
                    }
                
                
                
                ?>
            </button>
            <br>
            <?php 
                echo $pessoa->imprimir();
            
            ?>
        </form>
    </div>
    <br>
    <button class="btnVoltar"><a href="index.php">Voltar</a></button>
    
</body>
</html>