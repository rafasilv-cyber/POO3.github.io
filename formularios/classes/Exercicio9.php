<?php
class Exercicio9 {
    private $lado1;
    private $lado2;

    public function __construct($lado1, $lado2) {
        $this->lado1 = $lado1;
        $this->lado2 = $lado2;
    }

    public function calcular() {
        return 2 * ($this->lado1 + $this->lado2);
    }
}
