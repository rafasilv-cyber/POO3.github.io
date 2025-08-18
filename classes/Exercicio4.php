<?php
class Exercicio4 {
    private $base;
    private $altura;

    public function __construct($dados) {
        $this->base = $dados["base"];
        $this->altura = $dados["altura"];
    }

    public function resolver() {
        $area = ($this->base * $this->altura) / 2;
        return "A área do triângulo é $area m².";
    }
}
