<?php require_once __DIR__ . '/ReservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 10 – Reserva de Hotel</title>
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
        <h2>Reserva de Hotel</h2>
        <div class="card">
            <form method="post">
                <label>Nome do hóspede <input name="hospede" required></label>
                <div class="row">
                    <label>Noites <input type="number" name="noites" required></label>
                    <label>Tipo de quarto
                        <select name="quarto">
                            <option>Simples</option>
                            <option>Luxo</option>
                            <option>Suíte</option>
                        </select>
                    </label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $r = new ReservaHotel($_POST['hospede'], $_POST['noites'], $_POST['quarto']);
            echo "<h3>Resultado</h3><p>" . $r->mensagem() . "</p>";
        }
        ?>
    </div>
</body>

</html>