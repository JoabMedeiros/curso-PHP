<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio em PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    $preco = $_GET['preco'] ?? '0.01';
    $reaj = $_GET['reaj'] ?? '0';
    ?>
    <main>
        <h1>Reajustador de Preços</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="preco">Preço do Produto (R$)</label>
            <input type="number" name="preco" id="preco" min="0.01" step="0.01" value="<?= $preco ?>">
            
            <label for="reaj">Qual será o percentual de reajuste?(<strong><span id="p">?</span>%</strong>) </label>
            <input type="range" name="reaj" id="reaj" min="0" max="100" step="1" oninput="mudaValor()" value="<?= $reaj ?>">

            <input type="submit" value="Reajustar">
        </form>
    </main>  
    <?php 
        $aumento = $preco * $reaj / 100;
        $novoPreco = $preco + $aumento;
    ?>
    <section>
        <h2>Resultado do Reajuste</h2>
        <p>O produto custava R$ <?= number_format($preco, 2, ",", ".") ?>, com <strong><?= $reaj ?> % de aumento</strong> vai passar a custar <strong>R$ <?= number_format($novoPreco, 2, ",", ".") ?></strong> a partir de agora.</p>
    </section>  
    <script>
        //Declarações automáticas, quando abre já inicia elas, assim ela já chama a função abaixo assim que abre a página

        mudaValor();

        //Função abaixo serve para alterar o valor na tela de acordo com o range
        function mudaValor(){
            p.innerText = reaj.value;
        }
    </script>
</body>
</html>