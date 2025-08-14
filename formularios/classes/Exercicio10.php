<?php
class Exercicio10 {
    private $ultimo;

    public function __construct($ultimo) {
        $this->ultimo = $ultimo;
    }

    public function calcular() {
        $res = [];
        for ($i = 1; $i <= 3; $i++) {
            $res[] = pow(sqrt($this->ultimo) + $i, 2);
        }
        return $res;
    }
}
