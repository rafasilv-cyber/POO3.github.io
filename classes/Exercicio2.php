<?php
class Exercicio2 {
    private $ultimo;

    public function __construct($dados) {
        $this->ultimo = $dados["ultimo"];
    }

    public function resolver() {
        $n1 = $this->ultimo * 2;
        $n2 = $n1 * 2;
        $n3 = $n2 * 2;
        return "Próximos números: $n1, $n2, $n3";
    }
}
