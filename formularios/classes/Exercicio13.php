<?php
class Exercicio13 {
    public function calcular() {
        $multiplos = [];
        for ($i = 7; $i < 50; $i += 7) {
            $multiplos[] = $i;
        }
        return $multiplos;
    }
}
