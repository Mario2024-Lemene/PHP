<?php
// definindo que sera uma interface
interface Controlador{
    // funcoes abastratas que serao usadas no remote

    //esses metodos abstratos serao herdados pela classe filha
    public  function ligar();

    public  function desligar();

    public  function abrirMenu();
     
    public  function fecharMenu();

    public  function maisVolume();

    public  function menosVolume();

    public  function ligarMudo();

    public  function desligarMudo();

    public  function play();

    public  function pause();
}

?>