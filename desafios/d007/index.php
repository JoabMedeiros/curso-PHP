<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio de PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $minimo = 1_743.00;
        $salario = $_GET['salario'] ?? 1_743.00;
    ?>
    <main>
        <h1>Informe seu Salário</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="salario">Salário (R$)</label>
            <input type="number" name="salario" id="salario" value="<?= $salario ?>" step="0.01">
            <p>Considerando o salário mínimo em 2027 de <strong>R$ <?= number_format($minimo, 2, ",", ".") ?></strong></p>
            <input type="submit" value="Calcular">
        </form>
    </main>
    <section>
        <h2>Resultado Final</h2>
        <?php 
            $total = intdiv($salario, $minimo);
            $resto = $salario % $minimo;
            echo "Você recebe <strong>$total salários mínimos</strong> mais <strong>R$ " . number_format($resto, 2, ",", ".") . "</strong>.";
        ?>
    </section>
</body>
</html>