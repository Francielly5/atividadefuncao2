<?php
/*
1. Desenvolver uma função onde o usuário deve informar um número e 
a função deve verificar se ele é divisível por 10, por 5, por 2 ou se não é divisível por nenhum destes.
2. Desenvolver uma função que leia 3 números, os possíveis lados de um triângulo,
 e imprimir a classificação de acordo com tamanho dos lados.
3.Na usina de Angra dos Reis, os técnicos analisam a perda de massa de um material radioativo.
 Sabendo-se que este perde 25% de sua massa a cada 30 segundos, criar uma função que imprima o tempo necessário para que a massa desse material seja menor que 0.10.
4.Desenvolva uma função calcularIMC($peso, $altura) que receba o peso (kg) e a altura (m). 
A função deve calcular e retornar o valor do IMC (IMC= Peso/altura). Use a função para exibir o resultado de uma pessoa com 80KG e 1.80m.
*/

//1.

function verificardivisao($numero){

if ($numero % 10 == 0){
    return "Divisivel por 10";
} elseif ($numero % 5 == 0){
    return "Divisivel por 5";
} elseif ($numero % 2 == 0){
    return "Divisivel por 2";
} else {
    return "Não é divisivel por 10, 5 ou 2";
}

}

echo verificardivisao(30);

//2.

function classificarTriangulo($a, $b, $c) {

    // Primeiro verifica se forma um triângulo
    if ($a + $b > $c && $a + $c > $b && $b + $c > $a) {

        if ($a == $b && $b == $c) {
            return "Triangulo Equilatero";
        } elseif ($a == $b || $a == $c || $b == $c) {
            return "Triangulo Isosceles";
        } else {
            return "Triangulo Escaleno";
        }

    } else {
        return "Não forma um triangulo";
    }
}

echo"<br>";
echo"<br>";

// Exemplo de uso
echo classificarTriangulo(5, 5, 5); 

//3.

function calcularTempo($massaInicial) {
    $tempo = 0;

    while ($massaInicial >= 0.10) {
        $massaInicial = $massaInicial * 0.75; // perde 25%
        $tempo = $tempo + 30; // a cada 30 segundos
    }

    echo "Tempo necessario: " . $tempo . " segundos";
}

echo"<br>";
echo"<br>";


// Exemplo de uso
calcularTempo(1.0);

//4

function calcularIMC($peso, $altura) {
    $imc = $peso / ($altura * $altura);
    return $imc;
}

// Exemplo de uso
$peso = 80;
$altura = 1.80;

$resultado = calcularIMC($peso, $altura);

echo"<br>";
echo"<br>";

echo "IMC: " . $resultado;

