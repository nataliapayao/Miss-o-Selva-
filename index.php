<?php

require_once("funcoes.php");

$resultado = null;

if($_SERVER["REQUEST_METHOD"] == "POST"){

   $rm = $_POST["rm"];
    $resultado = calcularMissao($rm);

    salvarJson($resultado);

    salvarHistorico($resultado);
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Missão Montanha</title>

    <link rel="stylesheet" href="estilo.css">

</head>
<body>

<div class="container">

    <h1>🏔 MISSÃO MONTANHA</h1>

    <form method="POST">

        <label>Digite seu RM</label>

        <input type="number" name="rm" required>

        <button type="submit">
            INICIAR MISSÃO
        </button>

    </form>

    <?php if($resultado): ?>

        <div class="cards">

            <div class="card energia">
                <h3>⚡ Energia</h3>
                <p><?= $resultado["recursos"]["energia"] ?></p>
            </div>

            <div class="card agua">
                <h3>💧 Água</h3>
                <p><?= $resultado["recursos"]["agua"] ?></p>
            </div>

            <div class="card combustivel">
                <h3>⛽ Combustível</h3>
                <p><?= $resultado["recursos"]["combustivel"] ?></p>
            </div>

        </div>

        <div class="fase">

            <h2>📍 Dados da Missão</h2>

            <p><strong>Fase:</strong>
                <?= $resultado["fase"]["nome"] ?>
            </p>

            <p><strong>Distância:</strong>
                <?= $resultado["fase"]["distancia"] ?> km
            </p>

            <p><strong>Altitude:</strong>
                <?= $resultado["fase"]["altitude"] ?> m
            </p>

            <p><strong>Dificuldade:</strong>
                <?= $resultado["fase"]["dificuldade"] ?>
            </p>

        </div>

        <div class="final">

            <h2>📊 Recursos Finais</h2>

             <p>
        🎓 RM:
        <strong><?= $resultado["rm"] ?></strong>
    </p>

            <p>
                ⚡ Energia Final:
                <strong><?= $resultado["energia_final"] ?></strong>
            </p>

            <p>
                💧 Água Final:
                <strong><?= $resultado["agua_final"] ?></strong>
            </p>

            <p>
                ⛽ Combustível Final:
                <strong><?= $resultado["combustivel_final"] ?></strong>
            </p>

        </div>

        <?php if($resultado["falha"]): ?>

            <div class="falhou">
                ❌ MISSÃO FALHOU
            </div>

        <?php else: ?>

            <div class="sucesso">
                ✅ MISSÃO CONCLUÍDA
            </div>

        <?php endif; ?>

        <?php if($resultado["penalidade"]): ?>

            <div class="alerta">
                ⚠ Energia abaixo de 30%:
                Penalidade de 20 pontos aplicada
            </div>

        <?php endif; ?>

        <?php if($resultado["desidratacao"]): ?>

            <div class="alerta">
                ⚠ ALERTA DE DESIDRATAÇÃO
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

</body>
</html>