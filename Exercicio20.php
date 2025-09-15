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
Descritivo: Verifique se uma variável é maior ou igual a 100 
*******************************************************************************/


// Definição de uma variável numérica
$valor = 127;

// Verifica se $valor é maior ou igual a 100
if ($valor > 100) {
    echo "O número $valor é maior que 100.\n";
} else if ($valor == 100) {
    echo "O número $valor é igual a 100.\n";
} else {
    echo "O número $valor é menor que 100.\n";
}
?>