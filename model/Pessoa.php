<?php
    namespace Projeto\model; // Determinando o local do arquivo Pessoa
    require_once('Endereco.php');
    use Projeto\model\Endereco;

    class Pessoa{

        //public - todo mundo visualiza
        //private - Apenas a classe mãe visualiza
        //protected - Família visualiza (Herança)

        private int $codigo;
        private string $nome;
        private float $cpf;
        private string $telefone;
        private Endereco $endereco;
        private bool $status;

        //Primeiro método de qualquer classe

        public function __construct(int $codigo, string $nome, float $cpf, string $telefone, Endereco $endereco, bool $status){ //método com paramatros
            $this->codigo = $codigo;
            $this->nome = $nome;
            $this->cpf = $cpf;
            $this->telefone = $telefone;
            $this->endereco = $endereco;
            $this->status = $status;


        }//fim construtor com parametro

        //método Get e Set
        public function __get(string $dado):mixed{
            return $this->dado;
        }//fim do get

        public function __set(string $variavel, string $novoDado):void{
            $this->variavel = $novoDado;
        }//fim do set

        public function imprimir(){
            return "<br>Código: " .$this->codigo. "<br>Nome: " .$this->nome. "<br>Cpf: " .$this->cpf. "<br>Telefone: " .$this->telefone. "<br>Endereço: " .$this->endereco->imprimir(). "<br>Status: <br>" .$this->status;
        }//fim imprimir




    }//fim da classe pessoa








?>