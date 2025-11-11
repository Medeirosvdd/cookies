<?php require_once __DIR__ . '/Viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 7 – Viagem</title>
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
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }
    </style>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Viagem</h2>
        <div class="card">
            <form method="post">
                <label>Origem <input name="origem" required></label>
                <label>Destino <input name="destino" required></label>
                <div class="row">
                    <label>Distância (km) <input type="number" step="0.01" name="dist" required></label>
                    <label>Tempo (h) <input type="number" step="0.01" name="tempo" required></label>
                </div>
                <div class="row">
                    <label>Consumo (km/L) <input type="number" step="0.01" name="consumo" required></label>
                    <label>Preço do combustível (R$) <input type="number" step="0.01" name="preco" required></label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = new Viagem($_POST['origem'], $_POST['destino'], $_POST['dist'], $_POST['tempo'], $_POST['consumo'], $_POST['preco']);
            echo "<h3>Resultado</h3>" . $v->resumo();
        }
        ?>
    </div>
</body>

</html>