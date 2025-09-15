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
Descritivo: Faça um programa que converta temperatura entre Celsius e Fahrenheit baseado em uma escolha    
*******************************************************************************/


$graus   =   "Fahrenheit";
$temperatura = 100;

if ($graus ==="celsius"){
  $temperaConver = (9/5)  *  $temperatura + 32;
   echo "A temperatura é: " . $temperaConver ." Fahrenheit";
}
elseif ($graus  ===  "Fahrenheit" ){
    $temperaConver =  ($temperatura  -  32)   *  (5/9);
    echo "A temperatura é: " . $temperaConver ." Celsius";
}
else{
    echo "Insira ou Fahrenheit ou Celsius";
}
?>