<?php require_once __DIR__ . '/Pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 3 – Pedido</title>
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
        <h2>Pedido</h2>
        <div class="card">
            <form method="post">
                <label>Produto <input name="produto" required></label>
                <div class="row">
                    <label>Quantidade <input type="number" name="qtd" required></label>
                    <label>Preço unitário <input type="number" step="0.01" name="preco" required></label>
                    <label>Tipo de cliente
                        <select name="tipo">
                            <option value="normal">Normal</option>
                            <option value="premium">Premium</option>
                        </select>
                    </label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $p = new Pedido($_POST['produto'], $_POST['qtd'], $_POST['preco'], $_POST['tipo']);
            echo "<h3>Resultado</h3>" . $p->resumo();
        }
        ?>
    </div>
</body>

</html>