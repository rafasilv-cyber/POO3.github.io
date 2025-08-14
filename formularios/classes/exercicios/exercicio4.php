<?php // exercicio4.php
require_once("../classes/Exercicio4.php");

$base = $_POST['base'];
$altura = $_POST['altura'];

$obj = new Exercicio4($base, $altura);
echo "Área do triângulo: " . $obj->calcular() . " m²";
echo "<br><a href='../formularios/form5.php'>Próximo exercício</a>";
?>