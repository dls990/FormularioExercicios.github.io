<?php

class PerimetroRetangulo {

    public function calcularPerimetro() {
        $lados = 7;
        $lados2 = 12;

        $perimetro = 2 * ($lados + $lados2);
        echo "O perímetro do retângulo é: " . $perimetro . " metros.";
    }
}

$perimetroRetangulo = new PerimetroRetangulo();
$perimetroRetangulo->calcularPerimetro();