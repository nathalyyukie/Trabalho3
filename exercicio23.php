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
Descritivo: Verifique se 0 é idêntico a false 
*******************************************************************************/

// Declaramos duas variáveis diferentes
$numero = 0;       // variável do tipo inteiro (int)
$booleano = false; // variável do tipo booleano (bool)

// Verificação usando operador de identidade (===)
if ($numero === $booleano) {
    // Se forem idênticos (mesmo valor E mesmo tipo), exibe esta mensagem
    echo "0 é idêntico a false.";
} else {
    // Caso contrário, ou seja, se valor ou tipo forem diferentes
    echo "0 NÃO é idêntico a false.";
}
?>