<?php 
    namespace Projeto\view;
    require_once("../model/Endereco.php");
    require_once("../model/Pessoa.php");
    use Projeto\model\Endereco;
    use Projeto\model\Pessoa;
?>

<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Cadastrar Endereço</title>
</head>
<body>
    <h1>Cadastrar Endereço</h1>
    <br><br>
    <div class="cadastrarEndereco">
        <form method="POST">
            <label for="">Código: </label>
            <input type="number" name="codigo" id="cadastrarInput">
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
                        

                        $endereco = new Endereco($codigo, $logradouro, $numero, $bairro, $cep, $complemento, $cidade, $estado, $pais);

                    }catch(Except $erro){
                        echo "Algo deu errado <br><br> $erro";
                    }
                ?>
            </button>
            <?php 
                echo $endereco->imprimir();
            ?>
        </form>
    </div>
    <br>
    <button class="btnVoltar"><a href="index.php">Voltar</a></button>
</body>
</html>