<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php 
            $totalSegundos = $_GET['seg'] ?? 0;
        ?>
        <h1>Calculadora do Tempo</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="seg">Qual o total de Segundos?: </label>
            <input type="number" name="seg" id="seg" min="0" required value="<?= $totalSegundos ?>">
            <input type="submit" value="Calcular">
        </form>
    </main>
    <?php 
            $resto = $totalSegundos;
            
            $semanas = intdiv($resto, 604800);
            $resto = $resto % 604800;

            $dias = intdiv($resto, 86400);
            $resto = $resto % 86400;

            $horas = intdiv($resto, 3600);
            $resto = $resto % 3600;

            $minutos = intdiv($resto, 60);
            $resto = $resto % 60;

            $segundos = $resto;
        ?>
    <section>
        <h2>Totalizando tudo</h2>
        <p>Analisando o valor que você digitou, <strong><?= number_format($totalSegundos, 0, ",", ".") ?> de segundos</strong> equivalem a um total de:</p>
        <ul>
            <li><?= $semanas ?> semanas.</li>
            <li><?= $dias ?> dias.</li>
            <li><?= $horas ?> horas.</li>
            <li><?= $minutos ?> minutos.</li>
            <li><?= $segundos ?> segundos.</li>
        </ul>
    </section>
</body>
</html>