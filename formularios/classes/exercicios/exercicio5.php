<?php // exercicio5.php
require_once("../classes/Exercicio5.php");

$limite = $_POST['limite'];

$obj = new Exercicio5($limite);
echo "Múltiplos de 5: " . implode(", ", $obj->calcular());
echo "<br><a href='../formularios/form6.php'>Próximo exercício</a>";
?>