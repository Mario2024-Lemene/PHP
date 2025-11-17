<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projecto Banco</title>
</head>
<body>
    <h1>Contas a seram criadas </h1>
        <?php
            require_once "ContaBanco.php";
            //criacao das duas contas;
            $c1 = new ContaBanco();
            $c2 = new ContaBanco();
            // abrinco conta c1 e c2
            $c1->abrirConta("CC");//definindo o tipo de conta
            $c1->setDono("Jubileu");//definindo o dono da conta
            $c1->setNumConta(1234509876);//definindo numConta para c1

            $c2->abrirConta("CP"); //definindo o tipo de conta
            $c2->setDono("Creuza"); //definindo o dono da conta
            $c2->setNumConta(9876012345); //definindo o numConta para C2

            //testes de depositos na conta
            $c1->depositar(300);
            $c2->depositar(500);

            //teste de saque na rede
            $c2->sacar(100);

            //visualizando o status das contas
            echo "<h2>Visualizando as contas</h2>";
            echo "<pre>";
            print_r($c1);
            print_r($c2);
            echo "</pre>";

            $c1->fecharConta();


        ?>
</body>
</html>