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
Descritivo: Use o operador ternário para verificar se um número é positivo ou negativo  
*******************************************************************************/


//A variavel que possui o valor do numero.
$numero = -5;

//A variavel que guarda o valor do ternario, que verifica se o numero é positivo ou negativo.
$teste = ($numero >= 0) ? "O número é positivo!" : "O número é negativo!";

//Operador que coloca na tela o resultado.
echo $teste;
?>