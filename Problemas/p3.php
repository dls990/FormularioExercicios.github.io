<?php

echo" Se você lnçar um dado de 6 lados, a probabilidade de sair um número impar ? ";

class ProbavilidadeDado {
    
    public function calcularProbabilidade() {
        $totalLados = 6;
        $ladosImpares = 3;

        $probabilidade = $ladosImpares / $totalLados;

        return "A probabilidade de sair um número impar é: " . $probabilidade;
    }
}

$probabilidadeDado = new ProbavilidadeDado();
$probabilidade = $probabilidadeDado->calcularProbabilidade();
echo $probabilidade;