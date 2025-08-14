<?php // exercicio6.php
require_once("../classes/Exercicio6.php");

$aresta = $_POST['aresta'];

$obj = new Exercicio6($aresta);
echo "Volume do cubo: " . $obj->calcular() . " cm³";
echo "<br><a href='../formularios/form7.php'>Próximo exercício</a>";
