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
Descritivo: Crie uma condição que verifique se um triângulo é válido  
*******************************************************************************/

$a = 3; $b = 4; $c = 5; // lados

$positivos = ($a > 0 && $b > 0 && $c > 0);
$desigualdade = ($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a);

if ($positivos && $desigualdade) {
    echo "Triângulo válido";
} else {
    echo "Triângulo inválido";
}
