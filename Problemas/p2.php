<?php

echo 'Qual sera os 3 proximos numeros na sequencia 2, 4, 8, 16? ';

class sequencia {
    public $num1 = 2;
    public $num2 = 4;
    public $num3 = 8;
    public $num4 = 16;

    public $num5 = 16*2;

    public $num6 = 32*2;
    public $num7 = 64*2;

   public function proximosNumeros() {
        $num5 = $this->num5;
        $num6 = $this->num6;    
        $num7 = $this->num7;
         echo "</br>Os 3 proximos numeros na sequencia serao: " . $num5 . "," . $num6 . "," . $num7 . "\n";
    }

}

$sequencia = new sequencia();
$proximos = $sequencia->proximosNumeros();