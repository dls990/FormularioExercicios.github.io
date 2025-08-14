<?php

class Juros{
    public function calcularJuros() {
        $capital = 5000;
        $taxa = 0.08;
        $tempo = 5;

        $montante = $capital * pow((1 + $taxa), $tempo);
        $juros = $montante - $capital;

        echo "O montante após 5 anos é: " . $montante . " reais.<br>";
        echo "Os juros acumulados são: " . $juros . " reais.";
    }
}

$juros = new Juros();
$juros->calcularJuros();