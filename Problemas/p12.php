<?php
class Esfera {
    private $raio;

    public function __construct($raio) {
        $this->raio = $raio;
    }

    public function calcularAreaSuperficie() {
        return 4 * pi() * pow($this->raio, 2);
    }
}

$raio = 6;
$esfera = new Esfera($raio);
$area = $esfera->calcularAreaSuperficie();
echo "A area da superficie da espera com raio $raio é: " . $area . " metros quadrados.<br>";
