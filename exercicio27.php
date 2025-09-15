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
Descritivo: Teste se uma variável é maior que 100 OU menor que 50  
*******************************************************************************/

// Atribuímos um valor qualquer à variável
$valor = 150;

// Verifica se o valor é maior que 100 OU menor que 50
// O operador lógico "||" significa OU (basta uma condição ser verdadeira)
if ($valor > 100) {
    echo "O número $valor é maior que 100.";
} else if ($valor < 50) {
    echo "O número $valor é menor que 50.";
} else {
    echo "O número $valor está entre 50 e 100.";
}
?>