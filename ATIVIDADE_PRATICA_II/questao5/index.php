<?php 

function celsius_fahrenheit ($celsius) {
    return ($celsius * 9/5) + 32;
}

function fahrenheit_celsius ($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

$temperatura = (float) readline ("Digite a temperatura: ");

echo "Escolha a escala de destino:\n";
echo "1 - Converter Celsius para Fahrenheit\n";
echo "2 - Converter Fahrenheit para Celsius\n";
$opcao = (int) readline("Opção: ");

if ($opcao === 1) {
    $resultado = celsius_fahrenheit($temperatura);
    echo "\n$temperatura °C = " . number_format($resultado, 2) . " °F\n";
} else if ($opcao === 2) {
    $resultado = fahrenheit_celsius($temperatura);
    echo "\n$temperatura °F = " . number_format($resultado, 2) . " °C\n";
} else {
    echo "\nOpção inválida.\n";

}
?>
 