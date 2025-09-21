<?php 

$numeros = [];

for ($i = 1; $i <= 10; $i++) {
    $numeros [] = readline ("Digite o número $i: "); 
}

$impares = [];
$pares = [];

foreach ($numeros as $numero) {
    if ($numero % 2 == 0) {
    $pares [] = $numero;
    } else {
        $impares [] = $numero;
    }
}

echo "\nNúmeros pares:\n\n";
foreach ($pares as $par) {
    echo "$par\n";
}

echo "\nNúmeros ímpares:\n\n";
foreach ($impares as $impar) {
    echo "$impar\n";
}

?>