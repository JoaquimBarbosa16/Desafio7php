<?php require_once 'Pessoa.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de IMC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Cálculo de IMC</h2>

    <form method="post">
        <input type="text" name="nome" placeholder="Nome" required>

        <input type="number" step="0.01" name="peso" placeholder="Peso (kg)" required>

        <input type="number" step="0.01" name="altura" placeholder="Altura (m)" required>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $peso = (float)$_POST['peso'];
        $altura = (float)$_POST['altura'];

        if ($peso <= 0 || $altura <= 0) {
            echo "<p style='color:red;'>Valores inválidos!</p>";
        } else {

            $pessoa = new Pessoa(
                $_POST['nome'],
                $peso,
                $altura
            );

            echo "<div class='resultado'>";
            echo "<h3>Resultado:</h3>";
            echo $pessoa->exibirResultado();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>