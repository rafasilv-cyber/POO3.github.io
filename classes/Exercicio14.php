<?php
class Exercicio14 {
    private $distancia;
    private $velocidade;

    public function __construct($dados) {
        $this->distancia = $dados["distancia"];
        $this->velocidade = $dados["velocidade"];
    }

    public function resolver() {
        $tempo = $this->distancia / $this->velocidade;
        return "O tempo necessário é $tempo horas.";
    }
}
