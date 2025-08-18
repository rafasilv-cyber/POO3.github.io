<?php
class Exercicio1 {
    private $idadeMaria;

    public function __construct($dados) {
        $this->idadeMaria = $dados["idadeMaria"];
    }

    public function resolver() {
        $idadeJoao = $this->idadeMaria * 2;
        return "Se Maria tem {$this->idadeMaria} anos, João tem $idadeJoao anos.";
    }
}
