<?php

    class Idades {
        public function __construct()  {
            $IdadeMaria = 20;
            $IdadeJoao = 2 * $IdadeMaria;
            echo "Idade de Joao: " . $IdadeJoao . "\n";
        }
        public function getIdadeMaria() {
            return 20;
        }
        public function getIdadeJoao() {
            return 2 * $this->getIdadeMaria();
        }
        public function displayIdades() {
            echo "Idade de Maria: " . $this->getIdadeMaria() . "\n";
            echo "Idade de João: " . $this->getIdadeJoao() . "\n";
        }
    }

   $idade = new Idades();
   $idade->displayIdades();