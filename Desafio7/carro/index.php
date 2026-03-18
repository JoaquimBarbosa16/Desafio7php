<?php require_once 'Carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Carro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dados do Carro</h2>

    <form method="post">
        <input type="text" name="modelo" placeholder="Modelo do carro" required>

        <select name="combustivel">
            <option value="gasolina">Gasolina</option>
            <option value="etanol">Etanol</option>
        </select>

        <input type="number" step="0.01" name="tanque" placeholder="Tanque (litros)" required>

        <input type="number" step="0.01" name="consumo" placeholder="Consumo (km/l)" required>

        <input type="number" name="km" placeholder="KM rodados" required>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $carro = new Carro(
            $_POST['modelo'],
            $_POST['combustivel'],
            (float)$_POST['tanque'],
            (float)$_POST['consumo']
        );

        echo "<div class='resultado'>";
        echo "<h3>Resultado:</h3>";
        echo $carro->exibirResumo((int)$_POST['km']);
        echo "</div>";
    }
    ?>
</div>

</body>
</html>