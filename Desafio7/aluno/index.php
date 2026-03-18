<?php require_once 'Aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Cadastro do Aluno</h2>

    <form method="post">
        <input type="text" name="nome" placeholder="Nome do aluno" required>

        <input type="text" name="disciplina" placeholder="Disciplina" required>

        <input type="number" step="0.01" name="nota1" placeholder="Nota 1" required>
        <input type="number" step="0.01" name="nota2" placeholder="Nota 2" required>
        <input type="number" step="0.01" name="nota3" placeholder="Nota 3" required>

        <button type="submit">Calcular Média</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        // Validação simples
        $nota1 = (float)$_POST['nota1'];
        $nota2 = (float)$_POST['nota2'];
        $nota3 = (float)$_POST['nota3'];

        if ($nota1 < 0 || $nota1 > 10 || 
            $nota2 < 0 || $nota2 > 10 || 
            $nota3 < 0 || $nota3 > 10) {

            echo "<p style='color:red;'>Notas devem ser entre 0 e 10!</p>";

        } else {

            $aluno = new Aluno(
                $_POST['nome'],
                $_POST['disciplina'],
                $nota1,
                $nota2,
                $nota3
            );

            echo "<div class='resultado'>";
            echo "<h3>Resultado:</h3>";
            echo $aluno->exibirResultado();
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>