<?php

$produtos = [
    "Arroz" => 25.50,
    "Feijão" => 8.90,
    "Macarrão" => 6.30,
    "Óleo" => 7.80,
    "Açúcar" => 5.20
];


$total = 0;


foreach ($produtos as $nome => $preco) {
    echo "Produto: $nome - Preço: R$ " . number_format($preco, 2, ',', '.') . "<br>";
    $total += $preco;
}


echo "<br><strong>Valor total: R$ " . number_format($total, 2, ',', '.') . "</strong>";
?>
