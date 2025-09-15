<?php

/******************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programacão
Professor: Flores
Turma: ESOFT-2A
Componentes:
 25169060-2 - Alex Rafael Ferreira
 25177941-2 - Juan Pyerre de Sousa Carvalho 
 25044068-2 - Legiane Cristina de Souza Oliveira Chagas
 25182011-2 - Miguel Felipe Gazola
 25181985-2 - Nathaly Yukie Otofuji Honda
 25181898-2 - Pedro Paulo Rodrigues Mardegam
Data: 16 de Setembro de 2025
Descritivo: Escreva um código que calcule o IMC e classifique o resultado   
*******************************************************************************/

// Peso e altura
$peso = 60;      // em kg
$altura = 1.65;  // em metros

// Calcula o IMC
$imc = $peso / ($altura * $altura);

// Exibe o valor do IMC
echo "Seu IMC é: " . round($imc, 2) . "\n";

// Classificação do IMC
if ($imc < 18.5) {
    echo "Classificação: Abaixo do peso";

} elseif ($imc >= 18.5 && $imc <= 24.9) {
    echo "Classificação: Peso normal";

} elseif ($imc >= 25 && $imc <= 29.9) {
    echo "Classificação: Sobrepeso";

} elseif ($imc >= 30 && $imc <= 34.9) {
    echo "Classificação: Obesidade grau 1";

} elseif ($imc >= 35 && $imc <= 39.9) {
    echo "Classificação: Obesidade grau 2";

} else {
    echo "Classificação: Obesidade grau 3 (mórbida)";
}
?>

