<?php

class Multiplos {
    public function listarMultiplos($numero, $limite) {
        $multiplos = [];
        for ($i = $numero; $i < $limite; $i += $numero) {
            $multiplos[] = $i;
        }
        return $multiplos;
    }

    public function exibirMultiplos($numero, $limite) {
        $multiplos = $this->listarMultiplos($numero, $limite);
        echo "Múltiplos de $numero menores que $limite: " . implode(", ", $multiplos) . "<br>";
    }
}

$multiplos = new Multiplos();
$multiplos->exibirMultiplos(5, 30);