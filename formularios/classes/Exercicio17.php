<?php
class Exercicio17 {
    private $capital;
    private $taxa;
    private $anos;

    public function __construct($capital, $taxa, $anos) {
        $this->capital = $capital;
        $this->taxa = $taxa;
        $this->anos = $anos;
    }

    public function calcular() {
        return $this->capital * pow(1 + $this->taxa / 100, $this->anos);
    }
}
