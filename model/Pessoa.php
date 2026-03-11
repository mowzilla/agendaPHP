<?php
    namespace Projeto\model; // Determinando o local do arquivo Pessoa

    class Pessoa{

        //public - todo mundo visualiza
        //private - Apenas a classe mãe visualiza
        //protected - Família visualiza (Herança)

        private int $codigo;
        private string $nome;
        private float $cpf;
        private string $telefone;
        private string $endereco;
        private boolean $status;

        //Primeiro método de qualquer classe

        public function __construct(){ // método vazio para estanciar
            $this->codigo = 0;
            $this->nome = "";
            $this->cpf = 0;
            $this->telefone = "";
            $this->endereco = "";
            $this->status = true;
        }//fim método construtor

        public function __construct(int $codigo, string $nome, float $cpf, string $telefone, string $endereco, boolean $status){ //método com paramatros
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
            return "<br>Código" .$this->codigo."<br>Nome: ".$this->nome."<br>Cpf: ".$this->cpf."<br>Telefone: ".$this->telefone."<br>Endereço: ".$this->endereco."<br>Status: ".$this->status;
        }//fim imprimir




    }//fim da classe pessoa








?>