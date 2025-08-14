<?php

class SequenciaQuadrados {
    public function calcularQuadrados($quantidade) {
        $quadrados = [];
        for ($i = 1; $i <= $quantidade; $i++) {
            $quadrados[] = $i * $i;
        }
        return $quadrados;
    }

    public function exibirSequencia($quantidade) {
        $quadrados = $this->calcularQuadrados($quantidade);
        echo "Sequência de quadrados perfeitos: " . implode(", ", $quadrados) . "<br>";
    }
}

$sequencia = new SequenciaQuadrados();
$sequencia->exibirSequencia(8); 