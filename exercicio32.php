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
Descritivo: Faça um programa que classifique notas (A, B, C, D, F)   
*******************************************************************************/


// Função que recebe uma nota numérica e retorna a classificação em letra
function classificarNota($nota) {
    // Se a nota estiver entre 90 e 100, retorna "A" 
    if ($nota >= 90 && $nota <= 100) {
        return "A";
    
    // Se a nota estiver entre 80 e 89, retorna "B" 
    } elseif ($nota >= 80) {
        return "B";
    
    // Se a nota estiver entre 70 e 79, retorna "C" 
    } elseif ($nota >= 70) {
        return "C";
    
    // Se a nota estiver entre 60 e 69, retorna "D" 
    } elseif ($nota >= 60) {
        return "D";
    
    // Se a nota estiver entre 0 e 59, retorna "F" 
    } elseif ($nota >= 0) {
        return "F";
    
    // Se a nota for negativa ou maior que 100, retorna mensagem de erro
    } else {
        return "Nota inválida";
    }
}

// Exemplo de uso da função
$nota = 85; // Aqui definimos a nota que será classificada
echo "A nota $nota corresponde à classificação: " . classificarNota($nota);
?>