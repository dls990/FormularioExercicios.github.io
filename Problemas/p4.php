<?php

class areaEncontrada {
    
    public function calcularArea() {
        $base = 8;
        $altura = 6;
        $area = ($base * $altura) / 2;

        echo "A área do triângulo é: " . $area . " metros quadrados.";
    }
}

$areaTriangulo = new areaEncontrada();
$areaTriangulo->calcularArea();

?>