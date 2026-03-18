<?php require_once 'Funcionario.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Cadastro de Funcionário</h2>

    <form method="post">
        <label>Nome:
            <input type="text" name="nome" required>
        </label>

        <label>Cargo:
            <input type="text" name="cargo" required>
        </label>

        <label>Salário:
            <input type="number" step="0.01" name="salario" required>
        </label>

        <label>Carga Horária Semanal:
            <input type="number" name="carga" required>
        </label>

        <label>Bônus:
            <input type="number" step="0.01" name="bonus" required>
        </label>

        <label>Horas Extras:
            <input type="number" name="extras" required>
        </label>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $func = new Funcionario(
            $_POST['nome'],
            $_POST['cargo'],
            (float)$_POST['salario'],
            (int)$_POST['carga']
        );

        echo "<div class='resultado'>";
        echo "<h3>Resultado:</h3>";
        echo $func->exibirDetalhes(
            (float)$_POST['bonus'],
            (int)$_POST['extras']
        );
        echo "</div>";
    }
    ?>
</div>

</body>
</html>