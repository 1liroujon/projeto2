<?php
require_once "personagem.php";

class Guerreiro extends Personagem {

    public function __construct($nome) {
        parent::__construct($nome, 120);
    }

    public function atacar($inimigo) {
        $dano = rand(10,20);
        echo $this->nome . " atacou causando $dano de dano\n";
        $inimigo->receberDano($dano);
    }
}
?>