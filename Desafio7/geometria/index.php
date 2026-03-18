<?php require_once 'CalculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Geométrica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Calculadora de Área</h2>

    <form method="post">
        <select name="figura" required>
            <option value="quadrado">Quadrado</option>
            <option value="retangulo">Retângulo</option>
            <option value="circulo">Círculo</option>
        </select>

        <input type="number" step="0.01" name="valor1" placeholder="Valor 1 (lado/base/raio)" required>

        <input type="number" step="0.01" name="valor2" placeholder="Valor 2 (altura - apenas retângulo)">

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $figura = $_POST['figura'];
        $valor1 = (float)$_POST['valor1'];
        $valor2 = isset($_POST['valor2']) ? (float)$_POST['valor2'] : 0;

        if ($valor1 <= 0) {
            echo "<p style='color:red;'>Valores inválidos!</p>";
        } else {

            if ($figura === 'retangulo' && $valor2 <= 0) {
                echo "<p style='color:red;'>Informe altura válida!</p>";
            } else {

                $calc = new CalculadoraGeometrica($figura, $valor1, $valor2);

                echo "<div class='resultado'>";
                echo "<h3>Resultado:</h3>";
                echo $calc->exibirResultado();
                echo "</div>";
            }
        }
    }
    ?>
</div>

</body>
</html>