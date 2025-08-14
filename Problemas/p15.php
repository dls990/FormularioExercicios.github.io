<?php

class Proporcao {

    public function calcularCanetas() {
        $canetas = 4;
        $valor = 12;
        $precoMedio = $valor / $canetas;
        $valorTotal = $precoMedio * 10;

        echo "O valor total de 10 canetas é: " . $valorTotal . " reais.";
    }
}

$proporcao = new Proporcao();
$proporcao->calcularCanetas();