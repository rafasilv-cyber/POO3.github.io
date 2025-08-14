<?php // exercicio2.php
require_once("../classes/Exercicio2.php");

$num1 = $_POST['num1'];
$num2 = $_POST['num2'];
$num3 = $_POST['num3'];

$obj = new Exercicio2($num1, $num2, $num3);
$resultados = $obj->calcular();

echo "Próximos 3 números: " . implode(", ", $resultados);
echo "<br><a href='../formularios/form3.php'>Próximo exercício</a>";