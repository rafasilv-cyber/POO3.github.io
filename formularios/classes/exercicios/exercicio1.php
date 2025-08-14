<?php
require_once("../classes/Exercicio1.php");

$idadeMaria = $_POST['idadeMaria'];
$fator = $_POST['fator'];

$obj = new Exercicio1($idadeMaria, $fator);
$resultado = $obj->calcular();

echo "A idade de João é: {$resultado} anos";
echo "<br><a href='../formularios/form2.php'>Próximo exercício</a>";
