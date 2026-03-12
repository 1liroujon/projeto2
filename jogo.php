<?php

require_once "guerreiro.php";
require_once "mago.php";

function escolherPersonagem($jogador) {

    echo "Jogador $jogador escolha seu personagem:\n";
    echo "1 - Guerreiro\n";
    echo "2 - Mago\n";

    $opcao = trim(fgets(STDIN));

    if ($opcao == 1) {
        return new Guerreiro("Jogador $jogador");
    } else {
        return new Mago("Jogador $jogador");
    }
}

$j1 = escolherPersonagem(1);
$j2 = escolherPersonagem(2);

echo "\n--- BATALHA COMEÇOU ---\n";

$turno = 1;

while ($j1->getVida() > 0 && $j2->getVida() > 0) {

    echo "\nVida J1: ".$j1->getVida()."\n";
    echo "Vida J2: ".$j2->getVida()."\n";

    if ($turno == 1) {
        echo "\nTurno do Jogador 1\n";
        echo "1 - Atacar\n";
        echo "2 - Curar\n";

        $acao = trim(fgets(STDIN));

        if ($acao == 2) {
            $j1->curar(10);
            echo "Jogador 1 se curou\n";
        } else {
            $j1->atacar($j2);
        }

        $turno = 2;

    } else {

        echo "\nTurno do Jogador 2\n";
        echo "1 - Atacar\n";
        echo "2 - Curar\n";

        $acao = trim(fgets(STDIN));

        if ($acao == 2) {
            $j2->curar(10);
            echo "Jogador 2 se curou\n";
        } else {
            $j2->atacar($j1);
        }

        $turno = 1;
    }
}

echo "\n--- FIM DO JOGO ---\n";

if ($j1->getVida() <= 0) {
    echo "Jogador 2 venceu!\n";
} else {
    echo "Jogador 1 venceu!\n";
}

?>