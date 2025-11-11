<?php require_once __DIR__ . '/ConversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 6 – Conversor de Moeda</title>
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
        select,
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
    </style>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Conversor de Moeda</h2>
        <div class="card">
            <form method="post">
                <div class="row">
                    <label>Valor em BRL <input type="number" step="0.01" name="valor" required></label>
                    <label>Moeda destino
                        <select name="moeda">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                        </select>
                    </label>
                    <label>Cotação (BRL por 1 unidade) <input type="number" step="0.0001" name="cotacao" required></label>
                </div>
                <button type="submit">Converter</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $c = new ConversorMoeda();
            $v = $c->converter((float)$_POST['valor'], $_POST['moeda'], (float)$_POST['cotacao']);
            $fmt = number_format($v, 2, ',', '.');
            echo "<h3>Resultado</h3><p>Convertido: {$_POST['moeda']} $fmt</p>";
        }
        ?>
    </div>
</body>

</html>