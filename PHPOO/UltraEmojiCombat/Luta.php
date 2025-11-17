<?php
# ira importar o codigo do Lutador
require_once "Lutador.php";
class Luta
{
    private $desafiado;
    private $desafiante;
    private $rounds;
    private $aprovada;

    // metodos getters e setters
    private function getDesafiado()
    {
        return $this->desafiado;
    }
    private function setDesafiado($desafiado)
    {
        $this->desafiado = $desafiado;
    }

    private function getDesafiante()
    {
        return $this->desafiante;
    }
    private function setDesafiante($desafiante)
    {
        $this->desafiante = $desafiante;
    }

    private function setRounds($rounds)
    {
        $this->rounds = $rounds;
    }
    private function getRounds()
    {
        return $this->rounds;
    }

    private function getAprovada()
    {
        return $this->aprovada;
    }
    private function setAprovado($arpovador)
    {
        $this->aprovada = $arpovador;
    }

    // metodos publicos
    # recebe dois lutadores 
    public function marcarLuta(Lutador $l1, Lutador $l2)
    {
        if ($l1->getCategoria() == $l2->getCategoria() and ($l1 <> $l2)) {
            $this->setAprovado(true);
            $this->setDesafiante($l1);
            $this->setDesafiado($l2);
            echo "{$l1->getNome()} VS {$l2->getNome()}. <strong>Luta Marcada com sucesso!!</strong>";
        } else {
            $this->setAprovado(false);
            $this->setDesafiado(null);
            $this->setDesafiante(null);
        }
    }

    public function lutar()
    {
        if ($this->getAprovada()) {
            echo "<p>Desafiado</p>";
            $this->desafiado->apresentar();
            echo "<p>Desafiante</p>";
            $this->desafiante->apresentar();
            $aleatorio = random_int(0, 2); // ira gerar um numero aleatorio entre 1 ate 3
            switch ($aleatorio) {
                case 0:
                    echo "A luta foi um empate";
                    $this->desafiante->empatarLuta();
                    $this->desafiado->empatarLuta();
                    break;
                case 1:
                    echo "O desafiante Ganhou: Mais uma vitoria para o {$this->desafiante->getNome()}";
                    $this->desafiante->ganharLuta();
                    $this->desafiado->perderLuta();
                    break;
                case 2:
                    echo "O desafiado Ganhou: Mais uma vitoria para o {$this->desafiado->getNome()}";
                    $this->desafiante->perderLuta();
                    $this->desafiado->ganharLuta();
                    break;
            }
        } else {
            echo "<p><strong>ERROR</strong>. A luta não foi aprovada</p>";
        }
    }
}
