<?php // exercicio3.php
require_once("../classes/Exercicio3.php");

$lados = $_POST['lados'];

$obj = new Exercicio3($lados);
echo "Probabilidade de sair número ímpar: " . $obj->calcular() . "%";
echo "<br><a href='../formularios/form4.php'>Próximo exercício</a>";