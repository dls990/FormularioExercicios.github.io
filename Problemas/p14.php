<?php

class tempo {
    public function calcularTempo() {
        $velocidade = 80;
        $distancia = 240;

        $tempo = $distancia / $velocidade;
        echo "O tempo necessário para percorrer " . $distancia . " km a uma velocidade de " . $velocidade . " km/h é: " . $tempo . " horas.";
    }
}

$tempo = new tempo();
$tempo->calcularTempo();