<?php

class probabilidade {

    public function calcularProbabilidade() {
        $total = 52;
        $totalNaipes = 4;
        $totalCartasPorNaipe = $total / $totalNaipes;

        return "A probabilidade de tirar uma carta de um naipe específico é: " . $totalCartasPorNaipe;
    }
}

$probabilidade = new probabilidade();
echo $probabilidade->calcularProbabilidade();

echo "</br>Simplificando a fração: 1/13 , da 7,7%";

