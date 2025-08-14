<?php // exercicio9.php
require_once("../classes/Exercicio9.php");

$lado1 = $_POST['lado1'];
$lado2 = $_POST['lado2'];

$obj = new Exercicio9($lado1, $lado2);
echo "Perímetro do retângulo: " . $obj->calcular() . " m";
echo "<br><a href='../formularios/form10.php'>Próximo exercício</a>";
