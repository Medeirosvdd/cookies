<?php require_once __DIR__ . '/CalculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 11 – Geometria</title>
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
            border-radius: 10px;
            margin-bottom: 14px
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
    <script>
        function onFiguraChange(sel) {
            document.querySelectorAll('.box').forEach(b => b.style.display = 'none');
            document.getElementById('box-' + sel.value).style.display = 'block';
        }
    </script>
</head>

<body>
    <div class="wrap">
        <p><a href="../index.php">← Voltar</a></p>
        <h2>Calculadora Geométrica</h2>
        <div class="card">
            <form method="post">
                <label>Figura
                    <select name="figura" onchange="onFiguraChange(this)">
                        <option value="quadrado">Quadrado</option>
                        <option value="retangulo">Retângulo</option>
                        <option value="circulo">Círculo</option>
                    </select>
                </label>
                <div id="box-quadrado" class="box">
                    <label>Lado <input type="number" step="0.01" name="lado"></label>
                </div>
                <div id="box-retangulo" class="box" style="display:none">
                    <div class="row">
                        <label>Base <input type="number" step="0.01" name="base"></label>
                        <label>Altura <input type="number" step="0.01" name="altura"></label>
                    </div>
                </div>
                <div id="box-circulo" class="box" style="display:none">
                    <label>Raio <input type="number" step="0.01" name="raio"></label>
                </div>
                <button type="submit">Calcular</button>
            </form>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $c = new CalculadoraGeometrica();
            $a = $c->area($_POST['figura'], $_POST);
            echo "<h3>Resultado</h3><p>Figura: " . $_POST['figura'] . " | Área: " . number_format($a, 2, ',', '.') . "</p>";
        }
        ?>
    </div>
</body>

</html>