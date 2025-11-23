<?php
#declare(strict_types = 1);
# requisitando o arquivo helpers
require_once "helpers.php";
#requisistando o arquivo que esta dentro da pasta sistema chamado configuracao.php
require_once 'sistema/configuracao.php';
#requisitando o arquivo que esta dentro da pasta sistema/Nucle denominada Mensagem.php
include_once 'sistema/Nucleo/Mensagem.php';

# dando echo de funções no arquivo helper
$texto = "<h1>Ola</h1> <strong>Mundo</strong>"; // possui 49 caracteres
#$texto = "xxx";
echo saudacao();
echo "<hr>";
echo resumirTexto($texto, '50', "...");
echo "<hr>";

# tipos de dados em php
$string = "texto";
$int = 10;
$bool = true;
$float = 9.99;
$null = null;
var_dump($texto); // ire retornar o tipo de dado passado

// fuções dentro do PHP
echo "<hr>";
echo $total  = mb_strlen(trim($texto)); # ira contar os caracteres dentro de uma String menos os espacos antes de depois dos caracteres
echo "<hr>";
echo $resumo = mb_substr($texto, 0, 3); //no string texto a partir da posicao 1, ira pegar apenas 8 caracters
echo "<hr>";
echo $ocorencia = mb_strrpos($texto, 'n'); // encontra  a ultima ocorrencia do caractere "e" dessa $texto
echo "<hr>";
echo resumirTexto($texto, 7, "...");
echo "<hr>";
echo strip_tags("<h1>Ola Mundo.</h1> <p>Aula 1 de PHP avançado</p>"); // essas tags serão totalmente apagadas e so vai recolher o texto puro
echo "<hr>";
echo "<h3>Operador ternario</h3>";
$valor = 5;
echo ($valor ? $valor : 0); // se valor for verdadeiro escreve valor, caso seja falso deve escrever o valor 0
echo "<hr>";
echo formatarNumero(1000000);

echo "<hr>";
$data = date('Y-m-d H:i:s'); // guarda o dia/mes/ano Hora/minitos/segundos
echo $data . "<br>";
echo date_default_timezone_get();
//date_default_timezone_set();
echo "<hr>";

echo "<h3>Diferença de Datas</h3>";
echo contarTempo("2025-11-14 20:52:00");
echo "<hr>";

echo "<h3>Filtros em PHP</h3>";

// validando email
if (validarEmail("dolvino@icloud.com")) {
    echo '<p>Endereço de e-mail válido</p>';
} else {
    echo "<p>E-mail inválido</p>";
}

// validando endereço do IP 
if (validarIp('192.168.25.254')) {
    echo "<p>Ip valido pode prosseguir</p>";
} else {
    echo "<p>Ip invalido, tente novamente...</p>";
}

// validandoUrl
if (validarUrlComFiltro('https://dolvino')) {
    echo "<p>Url valido pode prosseguir</p>";
} else {
    echo "<p>URL invalido, tente novamente...</p>";
}

echo "<h3>Teste de URl </h3>";
$url = 'http://dolvinocom';
var_dump(validarUrlComFiltro($url));
echo "<hr>";
var_dump(validarURL($url));

echo "<h3>Constantes em PHP</h3>";
echo URL_DESENVOLVIMENTO;
echo "<hr>";
echo constant('URL_PRODUCAO'); // dando echo em uma constante
echo "<h3>Informação do Servidor</h3> <pre>";
echo  var_dump($_SERVER); // verificando todos os valores da contante $_SERVER do nosso PHP
echo "</pre>";
echo url('admin'); // usando a função url() do arquivo helper
echo "<hr>";

echo "<h3>Arrays ou Vetores</h3>";
echo $_SERVER['REQUEST_METHOD']; // pegando o valor de uma Arrray na chave 'REQUEST_METHOD'
echo "<br>";

//criação de um vetor de dados com chaves espciais
$meses = [
    'MEU_MES' => 'Janeiro',
    'SEGUNDO_MES' => 'Fevereiro',
    'TERCEIRO_MES' => 'Março',
    'QUARTO_MES' => 'Abril'
];
echo var_dump($meses);

echo "<br>";
echo $meses['MEU_MES'];
echo "<br>";

// função para percorer os valores de uma array
foreach ($meses as $chaves => $valores) {
    echo "{$valores}\e";
}
echo "<br>";

// função para percorer os valores das chaves de uma array
foreach ($meses as $chaves => $valores) {
    echo "{$chaves}\e";
}

echo "<br>";
echo data();
echo "<br>";
echo "<hr>";

echo dataAtual();
echo "<h3>Slugs e URL amigavies</h3>";
echo slug("Adão \"Negro\" - '2022'") . '<br>';
echo slug("Avatar 2: O Caminho da Água") . '<br>';
echo slug("Não! Não Olhe!") . '<br>';
echo slug("Sonic 2 - O Filme") . '<br>';
echo slug("NOVA SÉRIE NO DISNEY+") . '<br>';
echo slug("100 Melhores filmes") . '<br>';
echo slug("teste!@###$%6%%*%%*/?") . '<br>';
echo "<h3>Estruturas de Controle</h3>";
echo verSol() . "<br>";
echo hubParImpar(-7);

echo "<h3>Estrutura de Repetição</h3>";
for ($i = 0; $i < 10; $i++) {
    echo ($i % 2 == 0 ? "$i par" : " $i impar<br>");
}
tabuada(12, 12);

echo "<h3>Expressões regulares no PHP</h3>";
$cpf = '22222222222';
$limparNumero = preg_replace('/[^0-9]/', '♪', $cpf);
// ira substituir tudo diferente da expressão [0-9] e colocar o valor ♪ no lugar
echo $limparNumero."<br>";
var_dump(validarCPF($cpf));
echo "<h3>Introdução de Classes</h3>";
$msg = new Mensagem();//criando um objecto
// $msg->css = "Essa vai ser a mensagem";
$msg->rederizar();
echo "<pre>";
print_r($msg);
echo "</pre>";