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
Descritivo: Escreva um script que determine se um número é par ou ímpar 
*******************************************************************************/


// Define o número que será verificado
$numero = 7;

// Verifica se o número é divisível por 2
if ($numero % 2 == 0) {
    // Se o resto da divisão por 2 for zero, o número é par
    echo "O número $numero é par.";
} else {
    // Caso contrário, o número é ímpar
    echo "O número $numero é ímpar.";
}
?>