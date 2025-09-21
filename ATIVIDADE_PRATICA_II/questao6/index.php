<?php

function area_quadrado ($lado) {
    return $lado * $lado;
}

function area_retangulo ($base, $altura) {
    return $base * $altura;
}

function area_circulo ($raio) {
    return pi() * pow ($raio, 2);
}

echo "Escolha a figura geométrica:\n";
echo "1 - Quadrado\n";
echo "2 - Retângulo\n";
echo "3 - Círculo\n";
$opcao = (int) readline("Opção: ");

switch ($opcao) {
    case 1: 
        $lado = (float) readline("Digite o lado do quadrado: ");
        $resultado = area_quadrado($lado);
        echo "\nÁrea do quadrado: " . number_format($resultado, 2) . "\n";
        break;

    case 2: 
        $base = (float) readline("Digite a base do retângulo: ");
        $altura = (float) readline("Digite a altura do retângulo: ");
        $resultado = area_retangulo($base, $altura);
        echo "\nÁrea do retângulo: " . number_format($resultado, 2) . "\n";
        break;

    case 3:
        $raio = (float) readline("Digite o raio do círculo: ");
        $resultado = area_circulo ($raio);
        echo "\nÁrea do círculo: " . number_format($resultado, 2) . "\n";
        break;

    default:
        echo "\nOpção inválida.\n";
}

?>



