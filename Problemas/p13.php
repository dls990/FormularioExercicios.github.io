<?php

    class Multiplos {

        public function multiplosMenoresQue7($limite) {
            $multiplos = [];
            for ($i = 7; $i < $limite; $i += 7) {
                $multiplos[] = $i;
            }
            return $multiplos;
        }
    }
    $multiplos = new Multiplos();
    $resultado = $multiplos->multiplosMenoresQue7(50);
    echo "Múltiplos de 7 menores que 50: " . implode(", ", $resultado) . "<br>";