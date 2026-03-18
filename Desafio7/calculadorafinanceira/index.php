<?php require_once 'CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Financeira</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Parcelamento com Juros</h2>

    <form method="post">
        <input type="number" step="0.01" name="valor" placeholder="Valor da compra" required>

        <input type="number" name="parcelas" placeholder="Número de parcelas" required>

        <input type="number" step="0.01" name="juros" placeholder="Juros (% ao mês)" required>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $parcelas = (int)$_POST['parcelas'];
        $juros = (float)$_POST['juros'];

        if ($parcelas <= 0 || $juros < 0) {
            echo "<p style='color:red;'>Valores inválidos!</p>";
        } else {

            $calc = new CalculadoraFinanceira(
                (float)$_POST['valor'],
                $parcelas,
                $juros
            );

            echo "<div class='resultado'>";
            echo "<h3>Resultado:</h3>";
            echo $calc->exibirResumo();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>