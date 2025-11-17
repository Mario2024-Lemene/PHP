<?php 
declare(strict_types = 1);
#fara com que o tipo de dados a ser passados para as funções seja do tipo desejado nelas
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emoji Combat</title>
</head>

<body>
  <?php 
    
    require_once "Lutador.php";
    require_once "Luta.php";
    // vetores em pHp sao omo em javaScript
    // nao necessita falar o seu tamanh
    $l = array();
    $l[0] = new Lutador("Pretty Boy", "Fraça", 31, 1.75, 68.9, 11, 2, 1);
    $l[1] = new Lutador("PutScript", "Brasil", 29, 1.68, 57.8, 14, 2, 3);
    $l[2] = new Lutador("SnapShadow", "EUA", 35,1.65,80.9,12,2,1);
    $l[3] = new Lutador("Dead Code", "Australia", 28,1.93,81.6,13,0,2);
    $l[4] = new Lutador("UFOCobol", "Brasil",37,1.70,119.3,5,4,3);
    $l[5] = new Lutador("Nerdart", "EUA",30,1.81,105.7,12,2,4);
    echo "<pre>";
    print_r($l[5]);
    echo "</pre>";
    $l[3]->status();

    $luta = new Luta();
    $luta->marcarLuta($l[2], $l[3]);
    $luta->lutar();
  ?>
</body>

</html>