<?php 

$matriz1 = [];
$matriz2 = [];

echo "Digite os números da primeira matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz1 [$i][$j] = (int) readline("Matriz1[$i][$j]: ");
    }
}

echo "Digite os números da segunda matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz2 [$i][$j] = (int) readline("Matriz2[$i][$j]: ");
    } 
}

$resultado = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}

echo "\nMatriz Resultante (Soma): \n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo str_pad($resultado[$i][$j], 5, " ", STR_PAD_LEFT);
    }
    echo "\n";
}

?>
