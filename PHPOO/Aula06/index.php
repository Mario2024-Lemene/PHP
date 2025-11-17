<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Interface PHP</title>
</head>
<body>
    <h1>Projeto Controle Remote</h1>
    <?php
        require_once 'ControleRemote.php';
        $contr1 = new ControleRemote();
        $contr1->ligar(); // ligando a TV
        $contr1->play();
        $contr1->abrirMenu(); //mostrando a tela do menu
        $contr1->menosVolume(); // reduzindo o volume
        // $contr1->setVolume(49);

        $contr1->desligar();
        //$contr1->desligar();
        $contr1->maisVolume();
        echo "<pre>";
        print_r($contr1);
        echo "</pre>";

    ?>
</body>
</html>