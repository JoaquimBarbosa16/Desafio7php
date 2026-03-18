<?php require_once 'Pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Pedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Cadastro de Pedido</h2>

    <form method="post">
        <input type="text" name="produto" placeholder="Nome do produto" required>

        <input type="number" name="quantidade" placeholder="Quantidade" required>

        <input type="number" step="0.01" name="preco" placeholder="Preço unitário" required>

        <select name="cliente">
            <option value="normal">Cliente Normal</option>
            <option value="premium">Cliente Premium</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $pedido = new Pedido(
            $_POST['produto'],
            (int)$_POST['quantidade'],
            (float)$_POST['preco'],
            $_POST['cliente']
        );

        echo "<div class='resultado'>";
        echo "<h3>Resumo do Pedido:</h3>";
        echo $pedido->exibirResumo();
        echo "</div>";
    }
    ?>
</div>

</body>
</html>