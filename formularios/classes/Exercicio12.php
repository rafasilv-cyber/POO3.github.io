<?php
class Exercicio12 {
    private $raio;

    public function __construct($raio) {
        $this->raio = $raio;
    }

    public function calcular() {
        return 4 * pi() * pow($this->raio, 2);
    }
}
