<?php
class Exercicio8 {
    private $qtd1;
    private $preco1;
    private $qtd2;

    public function __construct($dados) {
        $this->qtd1 = $dados["qtd1"];
        $this->preco1 = $dados["preco1"];
        $this->qtd2 = $dados["qtd2"];
    }

    public function resolver() {
        $precoUnit = $this->preco1 / $this->qtd1;
        $total = $precoUnit * $this->qtd2;
        return "{$this->qtd2} camisetas custam R$ $total.";
    }
}
