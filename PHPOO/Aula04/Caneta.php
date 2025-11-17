<?php
    class Caneta{

        public $modelo;
        private $ponta;
        private $tampada;
        private $cor;

        // metodos getters e setters
        public function getModelo(){
            return $this->modelo;
        }

        public function setModelo($mod){
            $this->modelo = $mod;
        }

        public function getPonta(){
            return $this->ponta;
        }

        public function setPonta($num){
            $this->ponta = $num;
        }

        public function setCor($cor){
            $this->cor = $cor;
        }

        public function getCor(){
            return $this->cor;
        }
        // metodo tampar e destampar
        public function tampar(){
            $this->tampada = true;
        }

        public function destampar(){
            $this->tampada = false;
        }

        // metodo contrutor para facilitar a criacao de uma intancia
        public function __construct($mod, $pt, $color){
            $this->modelo = $mod;
            $this->setPonta($pt);
            $this->setCor($color);
            $this->tampar();
        }
    }
?>