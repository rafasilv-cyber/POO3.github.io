<?php // exercicio11.php
require_once("../classes/Exercicio11.php");

$total = $_POST['total'];
$ases = $_POST['ases'];

$obj = new Exercicio11($total, $ases);
echo "Probabilidade de tirar um Ás: " . $obj->calcular() . "%";
echo "<br><a href='../formularios/form12.php'>Próximo exercício</a>";
