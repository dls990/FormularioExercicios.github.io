<?php

class VolumeCubo {
    public function calcularVolume() {
        $aresta = 5;
        $volume = pow($aresta, 3);
        echo "O volume do cubo é: " . $volume . " metros cúbicos.";
    }
}

$volumeCubo = new VolumeCubo();
$volumeCubo->calcularVolume();