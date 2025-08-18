<?php
class Exercicio16 {
    public function __construct($dados) {}

    private function ehPrimo($n) {
        if ($n < 2) return false;
        for ($i=2; $i<=sqrt($n); $i++) {
            if ($n % $i == 0) return false;
        }
        return true;
    }

    public function resolver() {
        $primos = [];
        $n = 21;
        while (count($primos) < 5) {
            if ($this->ehPrimo($n)) {
                $primos[] = $n;
            }
            $n++;
        }
        return "Os 5 primeiros primos maiores que 20 são: " . implode(", ", $primos);
    }
}
