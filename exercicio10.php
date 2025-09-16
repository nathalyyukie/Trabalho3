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
Descritivo: Escreva um script que converta minutos em horas e minutos.
*******************************************************************************/



// Valor em minutos
$minutos = 90;

// Converte para horas
$horas = intdiv($minutos, 60);

// Converte o total de minutos para segundos
$minutos_restantes = $minutos % 60;

// Exibe o resultado
echo "$minutos minutos equivalem a $horas hora(s) e $minutos_restantes minuto(s).";

?>