<?php
class Exercicio13 {
    public function __construct($dados) {}

    public function resolver() {
        $multiplos = [];
        for ($i = 7; $i < 50; $i += 7) {
            $multiplos[] = $i;
        }
        return "Múltiplos de 7 menores que 50: " . implode(", ", $multiplos);
    }
}
