<?php
class Exercicio12 {
    private $raio;

    public function __construct($dados) {
        $this->raio = $dados["raio"];
    }

    public function resolver() {
        $area = 4 * pi() * pow($this->raio, 2);
        return "A área da superfície da esfera é " . round($area, 2) . " cm².";
    }
}
