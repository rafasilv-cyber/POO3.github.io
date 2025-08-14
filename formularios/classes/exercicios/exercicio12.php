<?php // exercicio12.php
require_once("../classes/Exercicio12.php");

$raio = $_POST['raio'];

$obj = new Exercicio12($raio);
echo "Área da superfície da esfera: " . $obj->calcular() . " cm²";
echo "<br><a href='../formularios/form13.php'>Próximo exercício</a>";
