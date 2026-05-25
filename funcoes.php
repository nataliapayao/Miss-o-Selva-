<?php

function calcularMissao($rm){

    // =========================
    // RECURSOS INICIAIS
    // =========================

    $energia = round($rm / 2);

    $agua = round($energia * 0.15);

    $combustivel = round(
        ($energia * 0.10)
        + ($agua * 0.40)
    );

    // =========================
    // FASE
    // =========================

    $fase = [

        "nome" => "Montanha",

        "distancia" => 42,

        "altitude" => 1800,

        "dificuldade" => 4
    ];

    // =========================
    // CONSUMOS
    // =========================

    $consumoEnergia =
        $fase["distancia"]
        * $fase["dificuldade"]
        * 2;

    $consumoAgua =
        $fase["distancia"] * 3;

    $consumoCombustivel =
        ($fase["altitude"] / 100) * 12;

    // =========================
    // FINAIS
    // =========================

    $energiaFinal =
        $energia - $consumoEnergia;

    $aguaFinal =
        $agua - $consumoAgua;

    $combustivelFinal =
        $combustivel - $consumoCombustivel;

    // =========================
    // CONDIÇÕES ESPECIAIS
    // =========================

    $penalidade = false;

    $desidratacao = false;

    $falha = false;

    if($energiaFinal < ($energia * 0.30)){

        $penalidade = true;
    }

    if($aguaFinal <= 10){

        $desidratacao = true;
    }

    if($combustivelFinal < 0){

        $falha = true;
    }

    // =========================
    // ARRAY FINAL
    // =========================

    return [

        "rm" => $rm,

        "recursos" => [

            "energia" => $energia,

            "agua" => $agua,

            "combustivel" => $combustivel
        ],

        "fase" => $fase,

        "energia_final" => $energiaFinal,

        "agua_final" => $aguaFinal,

        "combustivel_final" => $combustivelFinal,

        "penalidade" => $penalidade,

        "desidratacao" => $desidratacao,

        "falha" => $falha
    ];
}

function salvarJson($dados){

    $json = json_encode(
        $dados,
        JSON_PRETTY_PRINT
        | JSON_UNESCAPED_UNICODE
    );

    file_put_contents(
        "dados/missao.json",
        $json
    );
}

function salvarHistorico($dados){

    $texto = "";

    $texto .= "RM: "
    . $dados["rm"] . "\n";

    $texto .= "Energia: "
    . $dados["recursos"]["energia"] . "\n";

    $texto .= "Água: "
    . $dados["recursos"]["agua"] . "\n";

    $texto .= "Combustível: "
    . $dados["recursos"]["combustivel"] . "\n";

    $texto .= "Status: ";

    if($dados["falha"]){

        $texto .= "MISSÃO FALHOU\n";

    }else{

        $texto .= "MISSÃO CONCLUÍDA\n";
    }

    $texto .= "---------------------\n";

    file_put_contents(
        "dados/historico.txt",
        $texto,
        FILE_APPEND
    );
}
?>