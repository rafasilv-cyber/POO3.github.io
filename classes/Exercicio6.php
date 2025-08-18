<?php
class Exercicio6 {
    private $aresta;

    public function __construct($dados) {
        $this->aresta = $dados["aresta"];
    }

    public function resolver() {
        $volume = pow($this->aresta, 3);
        return "O volume do cubo é $volume cm³.";
    }
}
