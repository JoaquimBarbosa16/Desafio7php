<?php require_once 'Viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Planejamento de Viagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Planejamento de Viagem</h2>

    <form method="post">
        <input type="text" name="origem" placeholder="Origem" required>

        <input type="text" name="destino" placeholder="Destino" required>

        <input type="number" step="0.01" name="distancia" placeholder="Distância (km)" required>

        <input type="number" step="0.01" name="tempo" placeholder="Tempo (horas)" required>

        <input type="number" step="0.01" name="consumo" placeholder="Consumo do veículo (km/l)" required>

        <select name="combustivel">
            <option value="gasolina">Gasolina</option>
            <option value="etanol">Etanol</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $tempo = (float)$_POST['tempo'];

        if ($tempo <= 0) {
            echo "<p style='color:red;'>Tempo inválido!</p>";
        } else {

            $viagem = new Viagem(
                $_POST['origem'],
                $_POST['destino'],
                (float)$_POST['distancia'],
                $tempo,
                (float)$_POST['consumo'],
                $_POST['combustivel']
            );

            echo "<div class='resultado'>";
            echo "<h3>Resumo da Viagem:</h3>";
            echo $viagem->exibirResumo();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>