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
Descritivo: Teste se uma string é menor que outra em ordem alfabética    
*******************************************************************************/


//Define a primeira string
$string1 = "gato";

//Define a segunda string
$string2 = "pato";

//Compara as strings para saber qual vem por primeiro.
if ($string1 < $string2){
   
    echo $string1 . " vem antes do que " . $string2;

} elseif ($string1 > $string2){
    
    echo $string2 . " vem antes do que " . $string1;

} else {
   echo $string2 . " e " . $string1 .  " são a mesma palavra";
}
?>