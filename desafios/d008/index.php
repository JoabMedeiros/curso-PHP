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
        $numero = $_GET['num'];
    ?>
    <main>
        <h1>Informe um número e veja suas raízes</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="num">Número</label>
            <input type="number" name="num" id="num" value="<?= $numero ?>">
            <input type="submit" value="Calcular Raízes">
        </form>
    </main>
    <section>
        <h2>Resultado Final</h2>
        <?php 
            $raizQuadrada = $numero ** (1/2);
            $raizCubica = $numero ** (1/3);

            echo "Analisando o número <strong>$numero</strong> temos:";
            echo "<ul><li>A sua raiz quadrada é <strong>". number_format($raizQuadrada, 4, ",", ".") ."</strong>.</li>";
            echo "<li>A sua raiz cúbica é <strong>". number_format($raizCubica, 4, ",", ".") ."</strong></li></ul>.";
        ?>
    </section>
</body>
</html>