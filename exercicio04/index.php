<?php require_once __DIR__ . '/Carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 4 – Carro</title>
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
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }
    </style>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Carro</h2>
        <div class="card">
            <form method="post">
                <label>Modelo <input name="modelo" required></label>
                <div class="row">
                    <label>Combustível
                        <select name="combustivel">
                            <option>Gasolina</option>
                            <option>Etanol</option>
                        </select>
                    </label>
                    <label>Tanque cheio (L) <input type="number" step="0.01" name="tanque" required></label>
                </div>
                <div class="row">
                    <label>Consumo (km/L) <input type="number" step="0.01" name="consumo" required></label>
                    <label>Preço do combustível (R$) <input type="number" step="0.01" name="preco" required></label>
                </div>
                <label>Km rodados <input type="number" name="km" required></label>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $c = new Carro($_POST['modelo'], $_POST['combustivel'], $_POST['tanque'], $_POST['consumo'], $_POST['preco'], $_POST['km']);
            echo "<h3>Resultado</h3>" . $c->resumo();
        }
        ?>
    </div>
</body>

</html>