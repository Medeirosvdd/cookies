<?php require_once __DIR__ . '/Produto.php';
session_start();
if (!isset($_SESSION['p'])) {
    $_SESSION['p'] = serialize(new Produto('Produto', 0, 0));
} ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 5 – Produto</title>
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
        <h2>Produto</h2>
        <div class="card">
            <form method="post">
                <div class="row">
                    <label>Nome <input name="nome" required></label>
                    <label>Estoque inicial <input type="number" name="estoque" required></label>
                    <label>Valor unitário <input type="number" step="0.01" name="valor" required></label>
                </div>
                <button name="acao" value="definir" type="submit">Definir</button>
            </form>
        </div>
        <div class="card">
            <form method="post" style="margin-bottom:10px">
                <label>Entrada no estoque <input type="number" name="qtd"></label>
                <button name="acao" value="entrada" type="submit">Aplicar</button>
            </form>
            <form method="post">
                <label>Saída do estoque <input type="number" name="qtd"></label>
                <button name="acao" value="saida" type="submit">Aplicar</button>
            </form>
        </div>
        <?php
        $p = unserialize($_SESSION['p']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $acao = $_POST['acao'] ?? '';
            if ($acao === 'definir') {
                $p = new Produto($_POST['nome'], (int)$_POST['estoque'], (float)$_POST['valor']);
            }
            if ($acao === 'entrada') {
                $p->entrada((int)($_POST['qtd'] ?? 0));
            }
            if ($acao === 'saida') {
                $p->saida((int)($_POST['qtd'] ?? 0));
            }
            $_SESSION['p'] = serialize($p);
        }
        echo "<h3>Resumo</h3>" . $p->resumo();
        ?>
    </div>
</body>

</html>