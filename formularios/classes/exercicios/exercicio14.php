<?php // exercicio14.php
require_once("../classes/Exercicio14.php");

$velocidade = $_POST['velocidade'];
$distancia = $_POST['distancia'];

$obj = new Exercicio14($velocidade, $distancia);
echo "Tempo necessário: " . $obj->calcular() . " horas";
echo "<br><a href='../formularios/form15.php'>Próximo exercício</a>";
