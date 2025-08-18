<?php
class Exercicio5 {
    public function __construct($dados) {}

    public function resolver() {
        $multiplos = [];
        for ($i = 5; $i < 30; $i += 5) {
            $multiplos[] = $i;
        }
        return "Múltiplos de 5 menores que 30: " . implode(", ", $multiplos);
    }
}
