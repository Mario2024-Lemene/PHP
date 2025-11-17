<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Getters e Setters</title>
</head>
<body>
    <pre>
        <!-- codigo para rodar PHP -->
        <?php
        require_once 'Caneta.php';//importa a classe caneta

        $c1 = new Caneta("Bic Cristal",0.5, "Verde");//instancia de uma caneta
        $c2 = new Caneta("Nataraj", 1, "Azul");
        echo "<p>Eu tenho uma caneta da marca <strong>{$c1->getModelo()}</strong> que possui uma ponta de {$c1->getPonta()}</p>";
        print_r($c1);
        
        print_r($c2);
        ?>
    </pre>
</body>
</html>