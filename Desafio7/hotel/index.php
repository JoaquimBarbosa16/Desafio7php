<?php require_once 'ReservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Reserva de Hotel</h2>

    <form method="post">
        <input type="text" name="nome" placeholder="Nome do hóspede" required>

        <input type="number" name="noites" placeholder="Número de noites" required>

        <select name="quarto">
            <option value="simples">Quarto Simples (R$120)</option>
            <option value="luxo">Quarto Luxo (R$200)</option>
            <option value="suite">Suíte (R$350)</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $noites = (int)$_POST['noites'];

        if ($noites <= 0) {
            echo "<p style='color:red;'>Número de noites inválido!</p>";
        } else {

            $reserva = new ReservaHotel(
                $_POST['nome'],
                $noites,
                $_POST['quarto']
            );

            echo "<div class='resultado'>";
            echo "<h3>Resumo da Reserva:</h3>";
            echo $reserva->exibirResumo();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>