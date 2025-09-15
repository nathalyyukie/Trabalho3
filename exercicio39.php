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
Descritivo: Escreva um script que determine o maior entre três 
*******************************************************************************/

$x = 12; $y = 27; $z = 15;

$maior = $x;        // começa supondo que $x é o maior
if ($y > $maior) {  // se $y for maior que o atual
    $maior = $y;
}
if ($z > $maior) {  // se $z for maior que o atual
    $maior = $z;
}

echo "Maior: $maior"; // 27
