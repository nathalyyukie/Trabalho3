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
Descritivo: Compare se "10" (string) é igual a 10 (número)   
*******************************************************************************/



// O operador === compara tanto o valor quanto o tipo das variáveis
// "10" é uma string e 10 é um número inteiro, então os tipos são diferentes
if ("10" === 10) {
   
    echo "São iguais com =="; // Este bloco será executado apenas se os valores e os tipos forem iguais
} else {
    
    echo "São diferentes com ===";// Como os tipos são diferentes, este bloco será executado
}

?>
