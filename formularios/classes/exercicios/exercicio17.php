<?php // exercicio17.php
require_once("../classes/Exercicio17.php");

$capital = $_POST['capital'];
$taxa = $_POST['taxa'];
$tempo = $_POST['tempo'];

$obj = new Exercicio17($capital, $taxa, $tempo);
echo "Valor final após juros compostos: R$ " . $obj->calcular();
echo "<br><a href='../index.php'>Voltar ao início</a>";
