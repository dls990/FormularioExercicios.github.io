<?php

class VelocidadeMedia {

    public function CalcularVelocidadeMedia() {
        $distancia = 120;
        $hora = 2;
        $VelocidadeMedia = $distancia / $hora;
        echo "A velocidade média é: " . $VelocidadeMedia . " km/h.";
    }
}

$velocidadeMedia = new VelocidadeMedia();
$velocidadeMedia->CalcularVelocidadeMedia();