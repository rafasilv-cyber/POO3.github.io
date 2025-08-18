<?php
class Exercicio17 {
    private float $valor;
    private float $taxa;
    private int $tempo;

    public function __construct(array $dados) {
        $this->valor = isset($dados['valor']) ? floatval($dados['valor']) : 0;
        $this->taxa  = isset($dados['taxa']) ? floatval($dados['taxa'])/100 : 0;
        $this->tempo = isset($dados['tempo']) ? intval($dados['tempo']) : 0;
    }

    public function resolver(): string {
        $montante = $this->valor * pow((1 + $this->taxa), $this->tempo);
        return "Após {$this->tempo} anos, o valor será R$ " . number_format($montante, 2, ',', '.');
    }
}
