<?php
class Exercicio1 {
    private $numero1;
    private $numero2;

    public function __construct($numero1, $numero2) {
        $this->numero1 = $numero1;
        $this->numero2 = $numero2;
    }

    public function somar() {
        return $this->numero1 + $this->numero2;
    }
}
