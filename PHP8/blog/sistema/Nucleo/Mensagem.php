<?php

/**
 *
 */
class Mensagem
{
    //atributos da classe
    private $texto;
    private $css;

    //metodos da classe
    public function rederizar():string{
       return  $this->texto = $this->filtar("<h1>Mensagem padrão</h1>");
    }

    private function filtar(string $msg):string{
        return filter_var($msg, FILTER_SANITIZE_SPECIAL_CHARS);
    }
}
 