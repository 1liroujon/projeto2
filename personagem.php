<?php

abstract class Personagem {

    protected $nome;
    protected $vida;
    protected $vidaMax;

    public function __construct($nome, $vida) {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->vidaMax = $vida;
    }

    public function receberDano($dano) {
        $this->vida -= $dano;

        if ($this->vida < 0) {
            $this->vida = 0;
        }
    }

    public function curar($valor) {
        $this->vida += $valor;

        if ($this->vida > $this->vidaMax) {
            $this->vida = $this->vidaMax;
        }
    }

    public function getVida() {
        return $this->vida;
    }

    public function getNome() {
        return $this->nome;
    }

    abstract public function atacar($inimigo);
}
?>