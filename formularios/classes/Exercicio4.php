<?php
class Exercicio4 {
    private $base;
    private $altura;

    public function __construct($base, $altura) {
        $this->base = $base;
        $this->altura = $altura;
    }

    public function calcular() {
        return ($this->base * $this->altura) / 2;
    }
}
