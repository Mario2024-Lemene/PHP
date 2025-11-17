<?php
class ContaBanco{
    //atributos
    public $numConta;
    protected $tipo;
    private $dono;
    private $saldo;
    private $status;

    //metodos da classe
    public function abrirConta($t){
        $this->setTipo($t);
        $this->setStataus(true);
        
        //dando bonificacao ao tipo de conta aberta
        if($this->getTipo()== "CC"){
            $this->setSaldo(50);
        }elseif($this->getTipo()== "CP"){
            $this->setSaldo(150);
        }
    }
    public function fecharConta(){
        if($this->getSaldo() > 0){
            echo "<p>ERROR! A conta não pode ser fechada pois possui dinherio</p>";
        }elseif($this->getSaldo() < 0){
            echo "<p>ERROR! A conta possui uma divida não pode ser fechada</p>";
        }else{
            echo"Conta fechada com sucesso!";
            $this->setStataus(false);
        }

    }

    public function depositar($valor){
        if($this->getStatus()){
            $this->setSaldo($this->getSaldo() + $valor);
        }else{
            echo "<p>ERROR! A conta não esta ativada</p>";
        }
    }
    public  function sacar($valor){
        if($this->getStatus()){

            if($this->getSaldo() >= $valor){
                $this->setSaldo($this->getSaldo() - $valor);
                echo "<p>Saque feito com Sucesso</p>";
            }else{
                echo "<p>Impossivel realizar o saque no valor de: {$valor}</p>";
            }
        }else{
            echo "<p>Impossivel sacar o valor numa conta desativada</p>";
        }
    }
    public function pagarMensalidade(){
        //vendo o tipo de conta para a sacagem do valor
        if($this->getTipo() == "CC"){
            $v = 12;
        }elseif($thid->getTipo() == "CP"){
            $v = 20;
        }

        if($this->getStatus()){
            $this->setSaldo($this->getSaldo() - $v);
        }else{
            echo "<p>Impossivel pagar mensalidade de uma conta inativa</p>";
        }
    }

    //metodo getter e setter e contrutor
    public function __construct(){
        $this->saldo = 0;
        $this->setStataus(false);
    }

    public function getNumConta(){
        return $this->numConta;
    }

    public function setNumConta($num){
        $this->numConta=$num;
    }

    public function getTipo(){
        return $this->tipo;
    }

    public function setTipo($ti){
        $this->tipo=$ti;
    }

    public function setDono($nome){
        $this->dono = $nome;
    }
    public function getDono(){
        return $this->dono;
    }

    public function setSaldo($valor){
        $this->saldo = $valor;
    }
    public function getSaldo(){
        return $this->saldo;
    }

    public function getStatus(){
        return $this->status;
    }
    public function setStataus($conta){
        $this->status = $conta;
    }

}
?>