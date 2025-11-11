<?php require_once __DIR__ . '/CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 8 – Calculadora Financeira</title>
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
    </style>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Calculadora Financeira</h2>
        <div class="card">
            <form method="post">
                <div class="row">
                    <label>Valor da compra <input type="number" step="0.01" name="valor" required></label>
                    <label>Parcelas <input type="number" name="n" required></label>
                    <label>Juros mensal (ex: 0.02) <input type="number" step="0.0001" name="j" required></label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $c = new CalculadoraFinanceira();
            $par = $c->parcela((float)$_POST['valor'], (float)$_POST['j'], (int)$_POST['n']);
            $tot = $c->total((float)$_POST['valor'], (float)$_POST['j'], (int)$_POST['n']);
            $ju = $c->jurosPagos((float)$_POST['valor'], (float)$_POST['j'], (int)$_POST['n']);
            echo "<h3>Resultado</h3><ul>";
            echo "<li>Parcela: R$ " . number_format($par, 2, ',', '.') . "</li>";
            echo "<li>Total a pagar: R$ " . number_format($tot, 2, ',', '.') . "</li>";
            echo "<li>Juros pagos: R$ " . number_format($ju, 2, ',', '.') . "</li>";
            echo "</ul>";
        }
        ?>
    </div>
</body>

</html>