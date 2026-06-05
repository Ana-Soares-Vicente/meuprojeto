<?php

$produtos = [
    [
        "nome" => "cafezinho",
        "preco" => 3.50
    ],

    [
        "nome" => "bolinho de chocolate",
        "preco" => 5.90
    ],

    [
        "nome" => "chocolatinho quente",
        "preco" => 7.00
    ],
    [
        "nome" => "canequinha bonitinha",
        "preco" => 57.00
    ],
    [
        "nome" => "chocolatinho quente",
        "preco" => 7.00
    ],
    [
        "nome" => "cachorro",
        "preco" => 724.00
    ]
];

//filtrar os produtos com preço maior que 50 reels
$filtro = array_filter($produtos, function ($produto) {
    return $produto["preco"] > 50.00;
});

$desconto = array_map(function ($produto) {
    $produto["preco"] = $produto["preco"] * 0.85; //aplica um desconto de 15%
    return $produto;
}, $produtos);


echo "<h2>todos os produtos:</h2>";
foreach ($produtos as $produto) {
    echo "Produto: " . $produto["nome"] . "<br>";
    echo "Preço: R$ " . $produto["preco"] . "<br><br>";
}

echo "<h2>produtos com preço maior que R$ 50:</h2>";
foreach ($filtro as $produto) {
    echo "Produto: " . $produto["nome"] . "<br>";
    echo "Preço: R$ " . $produto["preco"] . "<br><br>";
}

echo"<h2>produtos com desconto de 15%:</h2>";
foreach ($desconto as $produto) {
    echo "Produto: " . $produto["nome"] . "<br>";
    echo "Preço com desconto: R$ " . $produto["preco"] . "<br><br>";
}

?>