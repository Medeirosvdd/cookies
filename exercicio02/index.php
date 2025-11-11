<?php require_once __DIR__ . '/Aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 2 – Aluno</title>
    <style>
        body {
            font-family: system-ui, Arial;
            background: #0a162f;
            color: #f5eedc;
            margin: 0
        }

        .wrap {
            max-width: 800px;
            margin: 32px auto;
            padding: 20px
        }

        a {
            color: #f5eedc
        }

        .card {
            background: #13234d;
            border: 1px solid rgba(255, 255, 255, .08);
            padding: 20px;
            border-radius: 10px
        }

        input,
        button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #31406a;
            background: #0f2048;
            color: #f5eedc;
            width: 100%
        }

        label {
            display: block;
            margin-bottom: 10px
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px
        }

        button {
            cursor: pointer
        }
    </style>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Aluno</h2>
        <div class="card">
            <form method="post">
                <label>Nome <input name="nome" required></label>
                <label>Disciplina <input name="disciplina" required></label>
                <div class="row">
                    <label>Nota 1 <input type="number" step="0.01" name="n1" required></label>
                    <label>Nota 2 <input type="number" step="0.01" name="n2" required></label>
                    <label>Nota 3 <input type="number" step="0.01" name="n3" required></label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $a = new Aluno($_POST['nome'], $_POST['disciplina'], $_POST['n1'], $_POST['n2'], $_POST['n3']);
            echo "<h3>Resultado</h3>" . $a->resumo();
        }
        ?>
    </div>
</body>

</html>