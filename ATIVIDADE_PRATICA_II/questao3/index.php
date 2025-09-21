<?php 

$produtos = [
    ["nome" => "Arroz", "quantidade" => "2", "preco" => "20.50"],
    ["nome" => "Feijão", "quantidade" => "4", "preco" => "9.90"],
    ["nome" => "Macarrão", "quantidade" => "5", "preco" => "4.50"],
    ["nome" => "Açúcar", "quantidade" => "1", "preco" => "6.50"],
];

echo str_pad("Produto", 15) . str_pad("Qtd", 10) . str_pad("Preço Unitário", 20) . "Total\n";
echo str_repeat("-", 60) . "\n";

$totalGeral = 0;
foreach ($produtos as $produto) {
    $total = $produto["quantidade"] * $produto["preco"];
    $totalGeral += $total;

    echo str_pad($produto["nome"], 15);
    echo str_pad($produto["quantidade"], 10);
    echo str_pad("R$ " . number_format($produto["preco"], 2, ',', '.'), 20);
    echo "R$ " . number_format($total, 2, ',', '.') . "\n";
}

echo str_repeat("-", 60) . "\n";
echo str_pad("Total Geral:", 45) . "R$ " . number_format($totalGeral, 2, ',', '.') . "\n";
?>