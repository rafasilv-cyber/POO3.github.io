<?php
class Exercicio5 {
    public function calcular() {
        $multiplos = [];
        for ($i = 5; $i < 30; $i += 5) {
            $multiplos[] = $i;
        }
        return $multiplos;
    }
}
