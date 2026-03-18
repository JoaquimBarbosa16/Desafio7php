<?php require_once 'ConversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moedas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Conversor de Moeda</h2>

    <form method="post">
        <input type="number" step="0.01" name="valor" placeholder="Valor em reais" required>

        <select name="moeda">
            <option value="USD">Dólar (USD)</option>
            <option value="EUR">Euro (EUR)</option>
        </select>

        <input type="number" step="0.01" name="cotacao" placeholder="Cotação atual" required>

        <button type="submit">Converter</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $valor = (float)$_POST['valor'];
        $cotacao = (float)$_POST['cotacao'];

        if ($cotacao <= 0) {
            echo "<p style='color:red;'>Cotação inválida!</p>";
        } else {

            $conversor = new ConversorMoeda(
                $valor,
                $_POST['moeda'],
                $cotacao
            );

            echo "<div class='resultado'>";
            echo "<h3>Resultado:</h3>";
            echo $conversor->exibirResultado();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>