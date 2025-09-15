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
Descritivo: Verifique se 10 é maior que 5   
*******************************************************************************/


// Definição de duas variáveis numéricas
$num1 = 10;
$num2 = 5;

// Verifica se $num1 é maior que $num2
if ($num1 > $num2) {
    // Exibe o resultado
    echo "$num1 é maior que $num2\n";
    // Exibe a diferença
    echo "A diferença é: " . ($num1 - $num2) . "\n";
} else {
    echo "$num1 não é maior que $num2\n";
}
?>
