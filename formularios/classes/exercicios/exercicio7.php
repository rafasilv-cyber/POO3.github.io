<?php // exercicio7.php
require_once("../classes/Exercicio7.php");

$distancia = $_POST['distancia'];
$tempo = $_POST['tempo'];

$obj = new Exercicio7($distancia, $tempo);
echo "Velocidade média: " . $obj->calcular() . " km/h";
echo "<br><a href='../formularios/form8.php'>Próximo exercício</a>";
