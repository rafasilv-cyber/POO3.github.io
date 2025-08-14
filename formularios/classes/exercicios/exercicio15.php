<?php // exercicio15.php
require_once("../classes/Exercicio15.php");

$qtd1 = $_POST['qtd1'];
$preco1 = $_POST['preco1'];
$qtd2 = $_POST['qtd2'];

$obj = new Exercicio15($qtd1, $preco1, $qtd2);
echo "Preço das canetas: R$ " . $obj->calcular();
echo "<br><a href='../formularios/form16.php'>Próximo exercício</a>";
