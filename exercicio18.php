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
Descritivo: Verifique se duas variáveis são idênticas em valor e tipo   
*******************************************************************************/



// Define duas variáveis com valores para comparar
$var1 = 100;        
$var2 = "100";      

// Usa o operador de identidade (===) para verificar se são idênticas
// Esse operador retorna true apenas se o valor e o tipo forem IGUAIS
if ($var1 === $var2) {
    echo "As variáveis são idênticas (mesmo valor e mesmo tipo).\n";
} else {
    echo "As variáveis NÃO são idênticas (valores ou tipos diferentes).\n";
}

