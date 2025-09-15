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
Descritivo: Crie uma expressão ternária que retorne "Maioridade" ou "Menoridade" baseado na idade 
*******************************************************************************/

//Variavel que armazena o valor da idade.
$idade = 18;

//Operador ternario que verifica se é maior ou menor de idade.
$teste = ($idade >= 18) ? "É maior de idade!" : "É menor de idade!";

//operador que escreve o resultado.
echo $teste;
?>