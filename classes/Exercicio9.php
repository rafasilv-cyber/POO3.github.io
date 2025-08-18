<?php
class Exercicio9 {
    private $lado1;
    private $lado2;

    public function __construct($dados) {
        $this->lado1 = $dados["lado1"];
        $this->lado2 = $dados["lado2"];
    }

    public function resolver() {
        $perimetro = 2 * ($this->lado1 + $this->lado2);
        return "O perímetro do retângulo é $perimetro m.";
    }
}
