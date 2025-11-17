<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 02 PHPOO</title>
</head>
<body>
    <pre>
        <?php
            require_once 'Caneta.php';//a classe caneta sera caregada nesse doc
            $can1 = new Caneta;
            $can1->modelo = 'BIC Cristal';
            $can1->cor = 'Verde';
            //$can1->ponta = 1.6;
            //$can1->carga = 100;
            //$can1->tampada = true;
            

            //chamando metodos da caneta
            $can1->tampar(); 
            $can1->rabiscar();

            print_r($can1);
        ?>
    </pre>
</body>
</html>