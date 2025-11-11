<?php
$itens = [
    ['Exercício 1 – Funcionario', 'exercicio01/index.php'],
    ['Exercício 2 – Aluno', 'exercicio02/index.php'],
    ['Exercício 3 – Pedido', 'exercicio03/index.php'],
    ['Exercício 4 – Carro', 'exercicio04/index.php'],
    ['Exercício 5 – Produto', 'exercicio05/index.php'],
    ['Exercício 6 – Conversor de Moeda', 'exercicio06/index.php'],
    ['Exercício 7 – Viagem', 'exercicio07/index.php'],
    ['Exercício 8 – Calculadora Financeira', 'exercicio08/index.php'],
    ['Exercício 9 – Pessoa (IMC)', 'exercicio09/index.php'],
    ['Exercício 10 – Reserva de Hotel', 'exercicio10/index.php'],
    ['Exercício 11 – Calculadora Geométrica', 'exercicio11/index.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Menu de Exercícios</title>
    <style>
        body {
            font-family: system-ui, Arial, sans-serif;
            background: #0a162f;
            color: #f5eedc;
            margin: 0
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 24px
        }

        h1 {
            margin: 0 0 16px;
            font-size: 28px
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 12px
        }

        a.card {
            display: block;
            padding: 16px;
            background: #13234d;
            color: #f5eedc;
            text-decoration: none;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .08)
        }

        a.card:hover {
            background: #1a2f66
        }

        small {
            opacity: .8
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Exercícios PHP – Classes</h1>
        <div class="grid">
            <?php foreach ($itens as $i => $item): ?>
                <a class="card" href="<?= htmlspecialchars($item[1]) ?>">
                    <strong><?= htmlspecialchars($item[0]) ?></strong><br>
                    <small><?= htmlspecialchars($item[1]) ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>