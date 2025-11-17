<!DOCTYPE html>
<html lang=pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 02 PHPOO</title>
</head>
<body>
    <?php

        require_once 'Caneta.php';//a classe caneta sera caregada nesse doc
        $can1 = new Caneta;
        // definindo os atributos da caneta
        $can1->cor = "azul";
        $can1->ponta = 0.5;
        $can1->modelo = 'BIC';
        $can1->tampada = true;
        $can1->carga = 100;
        //mostra o estado atual de um objeto
        print_r($can1);
        //destampado a caneta
        $can1->destampar();
        $can1->tampar();
        // chamando o metodo rabiscar
        $can1->rabiscar();

        // criando uma nova caneta
        $can2 = new Caneta;
        $can2->cor = 'preta';
        $can2->modelo='Nataraj';
        $can2->tampada = false;
        $can2->ponta= 0.4;
        print_r($can2)
    ?>
</body>
</html>