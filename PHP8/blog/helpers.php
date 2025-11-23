<?php
// criando uma funcao em php

/**
 * 
 * Mandara uma mensagem de saudação ao usuario
 * @param string $user o nome do usario a ser saudado
 * @return string retorno de uma string
 * @author Dolvino Mairo Lemene
 * */
function saudacao($user = 'Dolvino'): string
{
    $hora = date("G"); // pega a hora do sistema no formato de 24 horas
    $saudar = match (true) {
        $hora >= 0 and $hora <= 5 => "Boa madrugada",
        $hora >= 6 and $hora <= 11 => "Bom dia",
        $hora >= 12 and $hora <= 17 => "Boa tarde",
        default => "Boa noite"
    };

    return $saudar;
}


/**
 * Verifica se já há sol nesse dia
 * @author Dolvino Mario Lemene
 */
function verSol(): string
{
    $hora = date('G');
    switch ($hora) {
        case $hora >= 0 and $hora <= 5:
            $verSol = 'Muito cedo para ter sol';
            break;
        case $hora >= 6 and $hora <= 11:
            $verSol = 'O sol ja começou a rair';
            break;
        case $hora >= 12 and $hora <= 17:
            $verSol = 'O sol brilha de forma Escaldante! Beba muita água';
            break;
        default:
            $verSol = "Ja esta escuro, melhor dormir ou ficar em casa";
    }
    return $verSol;
}

/**
 * Ira fazer o resumo do texto, pegando o limite como caracteres desejados a serem colocados. Caso coloque 3 no limite, so ira retornar 3 string do texto todo feito
 * @param string $texto texto para ser resumido
 * @param int $limite a quantidade de caracteres que ira pegar no resumo
 * @param string $continue opcional - o que deve ser colocado no final do resumo
 * @return string retorno de string resumida
 * @author Dolvino Mario Lemene
 */
function resumirTexto(string $texto, int $limite, string $continue = "..."): string
{
    $textoLimpo = trim(strip_tags($texto)); // recebendo o texto e o deixando sem  espaço para ser trabalhado

    if (mb_strlen($textoLimpo) <= $limite) { // ira pegar o numero de caracteres existentes e ira comparar com o limite
        return $textoLimpo; // se o tamanho do texto foi menor ou igual ao limite ira retornar o texto limpo
    }

    $resumirTexto = mb_substr($textoLimpo, 0, mb_strrpos(mb_substr($textoLimpo, 0, $limite), '')); // faz com que o limite seja a posicao dos caracteres que nao serao cortado

    return "{$resumirTexto}{$continue}";
}
// função com tipo de retorno determinado

/**
 * Formatar um texto 
 * @param float $num - o valor a ser passado
 * @return string o número ja formatado 
 * @author Dolvino Mário Lemene
 *  */
function formatarNumero(float $num): string
{
    //$num - o valor a ser formatado
    // 2 a quantidade de numeros que terao na casa decimal
    //, o separador decimal
    //. o separador nos milhares
    return "R$ " . number_format($num, 2, ',', '.') . "";
}

// função para contar a diferença de datas entre algumas

/**
 * Retorna diferença entre datas - ano-mes-dia horas:minutos:segundos
 * @param string $data - data 
 * @return string a diferança das datas
 * @author Dolvino Mário Lemene
 */
function contarTempo(string $data): string
{
    // recebe a data atual do sistema e depois a passa em segundos
    $dataAtual = strtotime(date('Y-m-d H:i:s')); // a data atual sendo trasnformada para segundos
    $tempo = strtotime($data); // o tempo passado sendo transformado para segundos 

    $diferencaTempo = $dataAtual - $tempo; //pegando a diferança de tempo em segundos

    //pegando as unidade de tempo
    $segundo = $diferencaTempo;
    $minutos = round($diferencaTempo / 60); // acha o tempo em minutos e depois o arredonda
    $horas = round($diferencaTempo / 3600); // acha o tempo em horas e depois arredonda 
    $dia = round($diferencaTempo / 86400); // acha o tempo em dias e depois arredonda
    $semana = round($diferencaTempo / 604800); // acha o tempo em semanas depois arredonda
    $mes = round($diferencaTempo / 2419200); // acha o tempo em meses depois arredonda
    $anos = round($diferencaTempo / 29030400); // acha o tempo em ano depois arredonda 

    // definindo retorno baseado no tempo 
    if ($segundo <= 60) {
        return "agora";
    } else if ($minutos <= 60) {
        return $minutos == 1 ? "há 1 minuto" : "há {$minutos} minutos";
    } else if ($horas <= 23) {
        return $horas == 1 ? "há 1 hora" : "há {$horas} horas";
    } else if ($dia <= 6) {
        return $dia == 1 ? "ontem" : "há {$dia} dias";
    } else if ($semana <= 4) {
        return $semana == 1 ? "há 1 semana" : "há {$semana}";
    } else if ($mes <= 12) {
        return $mes == 1 ? "há 1 mes" : "há {$mes} meses";;
    } else {
        return $anos == 1 ? "há 1 ano" : "há {$anos} anos";
    }
}

//função para retornar a validação de de email
/**
 * Validar se o email esta devidamente escrito
 * @param string $email endereço de email do utilizador
 * @return bool
 * @author Dolvino Mario Lemene
 */
function validarEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// validar endereço do IP de uma maquina 
/**
 * Validar se o endereço IP esta devidamente escrito
 * @param string $ip endereço de ip
 * @return bool
 * @author Dolvino Mario Lemene
 */
function validarIp(string $ip): bool
{
    return filter_var($ip, FILTER_VALIDATE_IP);
}

// função para validar URL
/**
 * Validar se a url  esta devidamente escrito
 * @param string $url que pretende aceder
 * @return bool
 * @author Dolvino Mario Lemene
 */
function validarUrlComFiltro(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL);
}

/**
 * Validar se a url  esta devidamente escrito
 * @param string $url - verificação mais robusta
 * @return bool
 * @author Dolvino Mario Lemene
 */
function validarURL(string $url): bool
{
    //se a url tiver menos que 10 caracteres séra falsa
    if (strlen($url) < 10) {
        return false;
    }
    //coloquei aninhada para ter uma maior camada se segurança sobre a validação
    // verifica se a url esta a usar algum protocolo de transmisão de texto
    if (str_contains($url, "http://") or str_contains($url, "https://")) {
        // se a url tiver um ponto ira retornar verdade
        if (str_contains($url, ".")) {
            if (str_contains($url, '.')) {
                return true;
            }
        }
    }

    // verifica se a url não contem nenhum ponto e caso nao tenha retorna falso


    return false;
}

/**
 * Verifica se o onde o site esta a rodar
 * @author Dolvino Mario Lemene 
 */
function localhost(): bool
{

    $servidor = filter_input(INPUT_SERVER, 'SERVER_NAME'); // ira pegar da variavel global $_SERVER o index 'SERVER_NAME' e ira retornar o nome do servidor
    if ($servidor == "localhost") {
        return true;
    }

    return false;
}


function url(string $url): string
{
    // pega o nome do servidor 
    $servidor = filter_input(INPUT_SERVER, 'SERVER_NAME');

    $ambiente = ($servidor == 'localhost' ? URL_DESENVOLVIMENTO : URL_PRODUCAO); // se o servidor for localhost recebe  URL_DESENVOLVIMENTO caso não recebe a URL_PRODUCAO
    return "{$ambiente}{$url}";
}

/**
 * Retorna a data atual
 * @author Dolvino Mairo Lemene
 */
function data(): string
{
    $diaSemana = date('l');
    $diaAtual = date('j');
    $mesAtual = date('F');
    $anoAtual = date('Y');
    return "{$diaSemana}, {$mesAtual} {$diaAtual}, {$anoAtual}";
}

/**
 * Retorna a data atual no formato mes/dia/ano
 * @author Dolvino Mairo Lemene
 */
function dataAtual(): string
{
    $dia = date('d');
    $diaSemana = date('w');
    $mes = date('m') - 1;
    $ano = date('Y');

    $diasSemana = [
        'domingo',
        'segunda-feira',
        'terça-feira',
        'quarta-feira',
        'quinta-feira',
        'sexta-feira',
        'sabado'
    ];
    $mesesAno = ['Janeiro', 'fevereiro', 'Março', 'Abirl', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];

    $dataFromatada = $diasSemana[$diaSemana] . ', ' . $mesesAno[$mes] . ' ' . $dia . ', ' . $ano;
    return $dataFromatada;
}


function slug(string $string): string
{
    $mapa['a'] = 'ÃÂÁÀãâáàÉÈÊéèÎÍÌíìÓÔÕÒòóõôÚÙÛúùûÇç@#$%¨&*()_+"!}:/?{][\|,';
    $mapa['b'] = 'aaaaaaaaeeeeeiiiiioooooooouuuuuucc                   ';
    $slug = strtr(utf8_decode($string), utf8_decode($mapa['a']), utf8_decode($mapa['b']));
    $slug = strip_tags($slug);
    $slug = str_replace(' ', '-', $slug);
    $slug = str_replace(['-----', '----', '---', '--', '-'], '-', $slug);

    return strtolower($slug);
}

//usando match para verificar se os 10 primeiros digitos são impares ou par

/**Verifica se o número é impar ou par no intervalo de [0 - 9]
 * @param int $valor  número a ser verificado
 * @author Dolvino Mario Lemene 
 */
function hubParImpar(int $valor): string
{
    // se apanha um determinado valor passa esse retorno
    if (!$valor >= 10) {
        // nesse match() deves 
        $parImpar = match ($valor) {
            1, 3, 5, 7, 9 => 'Impar',
            0, 2, 4, 6, 8 => 'Par'
        };
        return $parImpar;
    }
    return "Tente usar outro método para o número $valor.";
}

/**
 * Fara uma tabuada simples 
 * @param int $valor o multiplicador principal
 * @param int $limite o final da tabuada
 * @return void sem retorno 
 * @author Dolvino Mairo Lemene
 */
function tabuada(int $valor, int $limite = 10)
{
    echo "TABUADA DE $valor<br>";
    for ($i = 0; $i <= $limite; $i++) {
        $mul = $i * $valor;
        echo "$i x $valor = <strong>$mul</strong> <br>";
    }
}

/**
 * Ira validar o CPF de uma pessoa
 * @param string $cpf o cpf do individuo
 * @return bool
 * @author Dolvino Mario Lemene
 */
function validarCPF(string $cpf): bool
{ 
    $cpf = preg_replace('[^0-9]', '', $cpf);//ira limpar todo que for diferente de [0-9]
    // ira ver se o cpf tem 11 caracteres ou se possui digitos repetidos(essa expresso foi retirada do site Live Regex)
    if (mb_strlen($cpf) != 11) {
        return false;
    }
    //  or preg_match('/{\d}\1{10}/', $cpf)

    return true;
}
