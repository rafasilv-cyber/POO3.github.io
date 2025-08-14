<?php // exercicio8.php
require_once("../classes/Exercicio8.php");

$qtd1 = $_POST['qtd1'];
$preco1 = $_POST['preco1'];
$qtd2 = $_POST['qtd2'];

$obj = new Exercicio8($qtd1, $preco1, $qtd2);
echo "Preço das camisetas: R$ " . $obj->calcular();
echo "<br><a href='../formularios/form9.php'>Próximo exercício</a>";
