<?php
class Exercicio15 {
    private $qtd;
    private $preco;
    private $qtdDesejada;

    public function __construct($qtd, $preco, $qtdDesejada) {
        $this->qtd = $qtd;
        $this->preco = $preco;
        $this->qtdDesejada = $qtdDesejada;
    }

    public function calcular() {
        $valorUnit = $this->preco / $this->qtd;
        return $valorUnit * $this->qtdDesejada;
    }
}
