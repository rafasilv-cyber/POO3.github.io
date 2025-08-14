<?php
class Exercicio16 {
    public function calcular() {
        $primos = [];
        $num = 21;
        while (count($primos) < 5) {
            if ($this->ehPrimo($num)) {
                $primos[] = $num;
            }
            $num++;
        }
        return $primos;
    }

    private function ehPrimo($n) {
        if ($n < 2) return false;
        for ($i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i == 0) return false;
        }
        return true;
    }
}
