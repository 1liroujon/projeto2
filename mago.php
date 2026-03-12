<?php
require_once "personagem.php";

class Mago extends Personagem {

    public function __construct($nome) {
        parent::__construct($nome, 100);
    }

    public function atacar($inimigo) {
        $dano = rand(15,25);
        echo $this->nome . " lançou magia causando $dano de dano\n";
        $inimigo->receberDano($dano);
    }
}
?>