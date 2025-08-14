<?php // exercicio13.php
require_once("../classes/Exercicio13.php");

$limite = $_POST['limite'];

$obj = new Exercicio13($limite);
echo "Múltiplos de 7: " . implode(", ", $obj->calcular());
echo "<br><a href='../formularios/form14.php'>Próximo exercício</a>";
