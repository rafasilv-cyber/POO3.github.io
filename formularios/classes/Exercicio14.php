<?php
class Exercicio14 {
    private $distancia;
    private $velocidade;

    public function __construct($distancia, $velocidade) {
        $this->distancia = $distancia;
        $this->velocidade = $velocidade;
    }

    public function calcular() {
        return $this->distancia / $this->velocidade;
    }
}
