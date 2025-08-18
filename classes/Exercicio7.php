<?php
class Exercicio7 {
    private $distancia;
    private $tempo;

    public function __construct($dados) {
        $this->distancia = $dados["distancia"];
        $this->tempo = $dados["tempo"];
    }

    public function resolver() {
        $velocidade = $this->distancia / $this->tempo;
        return "A velocidade média é $velocidade km/h.";
    }
}
