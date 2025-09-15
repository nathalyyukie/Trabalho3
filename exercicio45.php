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
Descritivo: Use operador ternário para verificar se uma string está vazia
*******************************************************************************/



// Define uma variável com uma string 
$texto = "Olá, mundo!";

// Usa o operador ternário para verificar se a string está vazia
// A função empty() retorna true se a string for vazia ou null
$resultado = ($texto === "" || $texto === " ") ? "A string é vazia" : "A string não é vazia";

// Exibe o resultado
echo $resultado;
?>