<?php
    class Caneta{
    var $modelo;
    var $cor;
    var  $ponta;
    var $carga;
    var $tampada;

    function tampar(){
        $this->tampada = true;
    }

    function rabiscar(){
        if($this->tampada == true){
             echo "<p>ERROR!!Eu nao posso rabiscar...</p>";
        }else{
            echo "<p>Estou rabiscar</p>";
        }
       
    }

    function destampar(){
        $this->tampada = false;
    }
    }
?>