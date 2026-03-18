<?php
require_once 'Produto.php';
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Controle de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Controle de Estoque</h2>

    <!-- Cadastro inicial -->
    <form method="post">
        <input type="text" name="nome" placeholder="Nome do produto" required>
        <input type="number" name="quantidade" placeholder="Quantidade inicial" required>
        <input type="number" step="0.01" name="valor" placeholder="Valor unitário" required>

        <button type="submit" name="criar">Criar Produto</button>
    </form>

    <hr><br>

    <!-- Movimentação -->
    <form method="post">
        <input type="number" name="movimento" placeholder="Quantidade" required>

        <button type="submit" name="entrada">Entrada</button>
        <button type="submit" name="saida">Saída</button>
    </form>

    <?php

    // Criar produto (salva na sessão)
    if (isset($_POST['criar'])) {
        $_SESSION['produto'] = [
            'nome' => $_POST['nome'],
            'quantidade' => (int)$_POST['quantidade'],
            'valor' => (float)$_POST['valor']
        ];
    }

    if (isset($_SESSION['produto'])) {

        $p = $_SESSION['produto'];

        $produto = new Produto($p['nome'], $p['quantidade'], $p['valor']);

        // Entrada
        if (isset($_POST['entrada'])) {
            $produto->entrada((int)$_POST['movimento']);
        }

        // Saída
        if (isset($_POST['saida'])) {
            $msg = $produto->saida((int)$_POST['movimento']);
            echo "<p>$msg</p>";
        }

        // Atualiza sessão
        $_SESSION['produto']['quantidade'] = $produto->exibirResumo() ? $produto->valorTotal() / $p['valor'] : $p['quantidade'];

        echo "<div class='resultado'>";
        echo "<h3>Status do Estoque:</h3>";
        echo $produto->exibirResumo();
        echo "</div>";
    }

    ?>
</div>

</body>
</html>