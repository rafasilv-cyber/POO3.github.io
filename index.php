<?php

spl_autoload_register(function ($class) {
    require_once __DIR__ . "/classes/$class.php";
});


$exercicio = isset($_GET['ex']) ? intval($_GET['ex']) : null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercícios PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .menu { margin-bottom: 30px; }
        .menu button { margin: 5px; padding: 10px; }
        form { margin-top: 20px; border: 1px solid #ccc; padding: 15px; }
    </style>
</head>
<body>
    <h1>Lista de Exercícios</h1>

    <div class="menu">
        <?php for ($i=1; $i<=17; $i++): ?>
            <a href="index.php?ex=<?= $i ?>">
                <button>Exercício <?= $i ?></button>
            </a>
        <?php endfor; ?>
    </div>

    <?php if ($exercicio): ?>
        <h2>Exercício <?= $exercicio ?></h2>

        
        <form method="post">
            <?php if ($exercicio == 1): ?>
                Idade de Maria: <input type="number" name="idadeMaria" required>
            <?php elseif ($exercicio == 2): ?>
                Último número da sequência: <input type="number" name="ultimo" required>
            <?php elseif ($exercicio == 3): ?>
                <p>Probabilidade do dado (clique em calcular)</p>
            <?php elseif ($exercicio == 4): ?>
                Base: <input type="number" name="base" required>
                Altura: <input type="number" name="altura" required>
            <?php elseif ($exercicio == 5): ?>
                <p>Múltiplos de 5 menores que 30 (fixo, clique em calcular)</p>
            <?php elseif ($exercicio == 6): ?>
                Aresta do cubo: <input type="number" name="aresta" required>
            <?php elseif ($exercicio == 7): ?>
                Distância: <input type="number" name="distancia" required>
                Tempo (horas): <input type="number" name="tempo" required>
            <?php elseif ($exercicio == 8): ?>
                Quantidade (ex: 3 camisetas): <input type="number" name="qtd1" required>
                Preço (ex: 60): <input type="number" name="preco1" required>
                Quantidade desejada: <input type="number" name="qtd2" required>
            <?php elseif ($exercicio == 9): ?>
                Lado 1: <input type="number" name="lado1" required>
                Lado 2: <input type="number" name="lado2" required>
            <?php elseif ($exercicio == 10): ?>
                <p>Complete a sequência (fixo, clique em calcular)</p>
            <?php elseif ($exercicio == 11): ?>
                <p>Probabilidade de tirar um Ás (fixo, clique em calcular)</p>
            <?php elseif ($exercicio == 12): ?>
                Raio: <input type="number" name="raio" required>
            <?php elseif ($exercicio == 13): ?>
                <p>Múltiplos de 7 menores que 50 (fixo, clique em calcular)</p>
            <?php elseif ($exercicio == 14): ?>
                Distância: <input type="number" name="distancia" required>
                Velocidade: <input type="number" name="velocidade" required>
            <?php elseif ($exercicio == 15): ?>
                Quantidade (ex: 4 canetas): <input type="number" name="qtd1" required>
                Preço (ex: 12): <input type="number" name="preco1" required>
                Quantidade desejada: <input type="number" name="qtd2" required>
            <?php elseif ($exercicio == 16): ?>
                <p>Próximos 5 primos maiores que 20 (fixo, clique em calcular)</p>
            <?php elseif ($exercicio == 17): ?>
                Valor investido: <input type="number" name="valor" required>
                Taxa (%): <input type="number" step="0.01" name="taxa" required>
                Tempo (anos): <input type="number" name="tempo" required>
            <?php endif; ?>
            
            <br><br>
            <button type="submit" name="resolver">Calcular</button>
        </form>
    <?php endif; ?>

    
    <?php
    if (isset($_POST['resolver']) && $exercicio) {
        $classe = "Exercicio$exercicio";
        if (class_exists($classe)) {
            $obj = new $classe($_POST);
            echo "<h3>Resultado:</h3>";
            echo "<p>" . $obj->resolver() . "</p>";
        } else {
            echo "<p>Classe $classe não encontrada!</p>";
        }
    }
    ?>
</body>
</html>
