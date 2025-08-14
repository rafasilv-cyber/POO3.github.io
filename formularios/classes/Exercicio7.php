<?php
class Exercicio7 {
    private $distancia;
    private $tempo;

    public function __construct($distancia, $tempo) {
        $this->distancia = $distancia;
        $this->tempo = $tempo;
    }

    public function calcular() {
        return $this->distancia / $this->tempo;
    }
}
