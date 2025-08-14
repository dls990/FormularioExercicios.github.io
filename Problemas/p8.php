<?php

class Proporcao {

    public function calcularCamisas () {
        $camisas = 3;
        $valor = 60;
        $precoMedio = $valor / $camisas;
        $valorTotal = $precoMedio * 5;

        echo "O valor total de 5 camisas é: " . $valorTotal . " reais."; 
    }
}

$proporcao = new Proporcao();
$proporcao->calcularCamisas();