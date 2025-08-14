<?php
class Exercicio6 {
    private $aresta;

    public function __construct($aresta) {
        $this->aresta = $aresta;
    }

    public function calcular() {
        return pow($this->aresta, 3);
    }
}
