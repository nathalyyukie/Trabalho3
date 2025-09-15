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
Descritivo: Crie uma expressão ternária que verifique se um ano é bissexto 
*******************************************************************************/


//Variavel que armazena o ano.
$ano = 1400;

//Operador ternario que verifica se o ano é bissexto.
$teste = ($ano % 4 == 0) ? "O ano é bissexto!" : "O ano não é bissexto.";

//Operador que faz aparecer na tela o resultado
echo $teste;





?>