<?php
//fazendo com que o Controlador seja implementado
require_once "Controlador.php";
class ControleRemote implements Controlador{
//atributos da class
private $volume;
private $ligado;
private $tocando;

//os metodos getters e setter de uma classe que recebe heranca de uma interface devem ser todos privados

//metodos getters e setter
private function getVolume(){
    return $this->volume;
}

private function setVolume($num){
    $this->volume = $num;
}

private function setLigado($ligar){
    $this->ligado = $ligar;
}

private function getLigado(){
    return $this->ligado;
}

private function getTocando(){
    return $this->tocando;
}

private function setTocando($val){
    $this->tocando = $val;
}

// metodo contrutor
public function __construct(){
    $this->setLigado(false);
    $this->setTocando(false);
    $this->setVolume(50);
}

//metodos do controlador
    public function ligar(){
        $this->setLigado(true);
        echo "<p>Ligado com sucesso</p>";
    }

    public function desligar(){
        $this->setLigado(false);
        echo "<p>Desligado com sucesso</p>";
    }

    public function abrirMenu(){ 
        if($this->getLigado()){
            echo "<p><strong>  M   E   N   U   </strong></p>";
            echo "Esta ligado: ", ($this->getLigado())? "SIM</p>": "NÃO</p>";
            echo "Esta tocando: ", ($this->getTocando())?"SIM</p>": "NÃO</p>";
            echo "<p>Volume: ". $this->getVolume(),"</p>";
            for($i = 0;  $i < $this->getVolume(); $i += 5){
                echo " I ";
            }
            echo "<br>";
        }else{
            echo "<p>A TV esta desligada! MENU indesponivel...</p>";
        }
    }
     
    public function fecharMenu(){
        echo "<p>Menu fechado...</p>";
    }

    public function maisVolume(){
        if($this->getLigado() && $this->getVolume() < 100){
            $this->setVolume($this->getVolume() + 5);
        }else{
            echo "<p>ERROR! A TV esta desligada...</p>";
        }
    }

    public function menosVolume(){
        if($this->getLigado() && $this->getVolume() > 0){
            $this->setVolume($this->getVolume() - 5);
        }else{
            echo "<p>ERROR! A TV esta desligada...</p>";
        }
    }

    public function ligarMudo(){
        if($this->getLigado() && $this->getVolume()> 0){
            $this->setVolume(0);
            echo "<p>Mudo ligado com sucesso</p>";
        }
    }

    public function desligarMudo(){
        if($this->getLigado() && $this->getVolume() == 0){
            $this->setVolume(45);
        }
    }

    public function play(){
        if($this->getLigado() && !($this->getTocando()) ){
            $this->setTocando(true);
            echo "<p>Ja esta tocando...</p>";
        }
    }

    public function pause(){
        if($this->getLigado() && $this->getTocando()){
            $this->setTocando(false);
            echo "<p>Ja não esta tocando...</p>";
        }
    }
}
?>