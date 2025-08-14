<?php
class Exercicio2 {
    private $n1;
    private $n2;
    private $n3;

    public function __construct($n1, $n2, $n3) {
        $this->n1 = $n1;
        $this->n2 = $n2;
        $this->n3 = $n3;
    }

    public function calcular() {
        $prox1 = $this->n3 * 2;
        $prox2 = $prox1 * 2;
        $prox3 = $prox2 * 2;
        return [$prox1, $prox2, $prox3];
    }
}
