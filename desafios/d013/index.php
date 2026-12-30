<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio PHP</title>
    <link rel="stylesheet" href="style.css">
    <style>
        img.nota{
            height: 50px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <?php 
        $saque = $_GET['saque'] ?? 0;
    ?>
    
    <main>
         
        <h1>Caixa Eletrônico</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="saque">Qual valor deseja sacar?(R$): <sup>*</sup></label>
            <input type="number" name="saque" id="saque" step="5" required value="<?= $saque ?>">
            <p style="font-size: 0.7em;"><sup>*</sup>Notas disponíveis: R$ 100, R$ 50, R$ 10 e R$ 5</p>
            <input type="submit" value="Sacar">


        </form>
    </main>
    <?php 
           
            $resto = $saque;

            $totalNotasCem = intdiv($resto, 100); //Calcula quantas notas de cem tem no saque
            $resto = $resto % 100; //atualiza o resto para a próxima divisão

            $totalNotasCinquenta = intdiv($resto, 50);
            $resto = $resto % 50;

            $totalNotasDez = intdiv($resto, 10);
            $resto = $resto % 10;

            $totalNotasCinco = intdiv($resto, 5);
         
        ?>
    <section>
        <h2>Saque de R$ <strong><?= number_format($saque, 2, ",", ".") ?></strong> realizado.</h2>
        <p>O caixa eletrônico vai te pagar as seguintes notas:</p>
        <ul>
            <li><img src="imagens/100-reais.jpg" alt="Nota de Cem" class="nota"> x<?= $totalNotasCem ?></li>
            <li><img src="imagens/50-reais.jpg" alt="Nota de Cinquenta" class="nota"> x<?= $totalNotasCinquenta ?></li>
            <li><img src="imagens/10-reais.jpg" alt="Nota de Dez" class="nota"> x<?= $totalNotasDez ?></li>
            <li><img src="imagens/5-reais.jpg" alt="Nota de Cinco" class="nota"> x<?= $totalNotasCinco ?></li>
        </ul>
    </section>
</body>
</html>