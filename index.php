<?php

// 1. Verificar se um número é divisível por 10, 5, 2 ou nenhum deles
function verificarDivisibilidade($numero) {
    if ($numero % 10 == 0) {
        echo "O número $numero é divisível por 10.";
    } elseif ($numero % 5 == 0) {
        echo "O número $numero é divisível por 5.";
    } elseif ($numero % 2 == 0) {
        echo "O número $numero é divisível por 2.";
    } else {
        echo "O número $numero não é divisível por 10, 5 ou 2.";
    }
}

echo "<h3>Divisibilidade</h3>";
verificarDivisibilidade(25);



echo "<hr>";



// 2. Classificar um triângulo pelo tamanho dos lados
function classificarTriangulo($lado1, $lado2, $lado3) {
    if (
        $lado1 + $lado2 > $lado3 &&
        $lado1 + $lado3 > $lado2 &&
        $lado2 + $lado3 > $lado1
    ) {
        if ($lado1 == $lado2 && $lado2 == $lado3) {
            echo "O triângulo é Equilátero.";
        } elseif ($lado1 == $lado2 || $lado1 == $lado3 || $lado2 == $lado3) {
            echo "O triângulo é Isósceles.";
        } else {
            echo "O triângulo é Escaleno.";
        }
    } else {
        echo "Os valores informados não formam um triângulo.";
    }
}

echo "<h3>Classificação do Triângulo</h3>";
classificarTriangulo(5, 5, 8);



echo "<hr>";



// 3. Calcular tempo para massa radioativa ficar menor que 0.10
function calcularTempoMassa($massaInicial) {
    $tempo = 0;
    $massa = $massaInicial;

    while ($massa >= 0.10) {
        $massa = $massa * 0.75;
        $tempo = $tempo + 30;
    }

    echo "Massa inicial: $massaInicial <br>";
    echo "Massa final: " . number_format($massa, 4) . "<br>";
    echo "Tempo necessário: $tempo segundos.";
}

echo "<h3>Perda de Massa Radioativa</h3>";
calcularTempoMassa(1);



echo "<hr>";



// 4. Calcular IMC
function calcularIMC($peso, $altura) {
    $imc = $peso / ($altura * $altura);
    return $imc;
}

echo "<h3>Cálculo de IMC</h3>";

$peso = 80;
$altura = 1.80;

$resultado = calcularIMC($peso, $altura);

echo "Peso: $peso kg <br>";
echo "Altura: $altura m <br>";
echo "IMC: " . number_format($resultado, 2);

?>