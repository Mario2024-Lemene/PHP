<?php
class Lutador{
// atributos da classe lutador
    private $nome;
    private $nacionalidade;
    private $idade;
    private $peso;
    private $categoria;
    private $altura;
    private $vitoria;
    private $derrotas;
    private $empates;

    public function __construct($nome, $nacionalidade, $idade,$altura,$peso,$vitoria, $derrotas, $empates){
        $this->setNome($nome);
        $this->setNacionalidade($nacionalidade);
        $this->setIdade($idade);
        $this->setPeso($peso);
        $this->setAltura($altura);
        $this->setDerrotas($derrotas);
        $this->setEmpates($empates);
        $this->setVitorias($vitoria);
    }

    // metodos getters e setters
    public function getNome(){
        return $this->nome;
    }
    private function setNome($nome){
        $this->nome = $nome;
    }

    private function getVitorias(){
        return $this->vitoria;
    }

    private function setVitorias($num){
        $this->vitoria = $num;
    }

    private function getAltura(){
        return $this->altura;
    }
    
    private function setAltura($altura){
        $this->altura = $altura;
    }

    private function getNacionalidade(){
        return $this->nacionalidade;
    }
    private function setNacionalidade($nacionalidade){
        $this->nacionalidade = $nacionalidade;
    }

    private function getIdade(){
        return $this->idade;
    }
    private function setIdade($idade){
        $this->idade = $idade;
    }

    public function getCategoria(){
        return $this->categoria;
    }
    private function setCategoria(){
        if($this->getPeso() < 52.2){
            $this->categoria = "Invalido";
        }elseif($this->getPeso() <= 70.3){
            $this->categoria = "Leve";
        }elseif($this->getPeso() <= 83.9){
            $this->categoria = "Médio";
        }elseif($this->getPeso() <= 120.2){
            $this->categoria = "Pesado";
        }else{
            $this->categoria = "Invalido";
        }
    }

   

    private function setDerrotas($derrota){
      $this->derrotas = $derrota;
    }
    private function getDerrotas(){
        return $this->derrotas;
    }

    private function getEmpates(){
        return $this->empates;

    }
    private function setEmpates($empates){
        $this->empates = $empates;
    }

    private function setPeso($peso){
        $this->peso =$peso;
        // nao recebe parametors esse setCategoria
        $this->setCategoria();
    }
    private function getPeso(){
        return $this->peso;
    }

    // metodos da classe
    public function apresentar(){
        echo "<pre>";
       echo "<p>---------------------------------</p>";
       echo "<p>CHEGOU A HORA! O lutador ". $this->getNome();
       echo "</p><p>Veio direto de ".$this->getNacionalidade();
       echo "</p><p>Com ". $this->getIdade() ." anos de idade e na categoria dos pesos ". $this->getCategoria() ." </p>";
       echo "<p>Ele tem " . $this->getVitorias() . " vitorias ". $this->getDerrotas() . " derrotas e ". $this->getEmpates() ." empates</p>";
       echo "</pre>";
    }

    public function status(){
        echo "------------------------------------";
        echo "<pre>Nome: {$this->getNome()}\n";
        echo "Nacionalidade: {$this->getNacionalidade()}\n";
        echo "Idade: {$this->getIdade()}\n";
        echo "Altura: {$this->getAltura()}\n";
        echo "Peso: {$this->getPeso()}\n";
        echo "Categorias: {$this->getCategoria()}\n";
        echo "Vitorias: {$this->getVitorias()}\n";
        echo "Derrotas: {$this->getDerrotas()}\n";
        echo "Empates: {$this->getEmpates()}</pre>";
    }

    public function ganharLuta(){
        echo "<p>O lutador {$this->getNome()}.Ganhou a luta!!</p>";
        $this->setVitorias($this->getVitorias() + 1);
    }

    public function perderLuta(){
        $this->setDerrotas($this->getDerrotas() + 1);
        echo "<p>O lutador {$this->getNome()}. Perdeu a luta!!</p>";
    }

    public function empatarLuta(){
        echo "<p>O lutador {$this->getNome()}. Empatou a luta!!</p>";
        $this->setEmpates($this->getEmpates() + 1);
    }
}

?>

