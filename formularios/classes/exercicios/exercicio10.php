<?php // exercicio10.php
require_once("../classes/Exercicio10.php");

$n = $_POST['n'];

$obj = new Exercicio10($n);
echo "Próximos números: " . implode(", ", $obj->calcular());
echo "<br><a href='../formularios/form11.php'>Próximo exercício</a>";
