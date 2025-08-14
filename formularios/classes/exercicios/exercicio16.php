<?php // exercicio16.php
require_once("../classes/Exercicio16.php");

$quantidade = $_POST['quantidade'];

$obj = new Exercicio16($quantidade);
echo "Números primos: " . implode(", ", $obj->calcular());
echo "<br><a href='../formularios/form17.php'>Próximo exercício</a>";
