<?php
    class Caneta{
    public  $modelo;
    public  $cor;
    private   $ponta;
    protected  $carga;
    protected  $tampada;

    public function tampar(){
        $this->tampada = true;
    }

    public function rabiscar(){
        if($this->tampada == true){
             echo "<p>ERROR!!Eu nao posso rabiscar...</p>";
        }else{
            echo "<p>Estou rabiscar</p>";
        }
       
    }

    public function destampar(){
        $this->tampada = false;
    }

}
?>