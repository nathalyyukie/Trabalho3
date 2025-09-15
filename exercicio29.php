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
Descritivo: Teste se uma string não está vazia E tem mais de 3 caracteres   
*******************************************************************************/


// Define uma variável de exemplo com uma string
$texto = "Olá mundo";  

// Verifica se a string NÃO está vazia E tem mais de 3 caracteres
if (!empty($texto) && strlen($texto) > 3) {
    
    // Se a string passar nos dois testes acima, exibe esta mensagem
    echo "A string NÃO está vazia e tem mais de 3 caracteres.";

} else {
    
    // Caso contrário, exibe que está vazia ou é curta demais
    echo "A string está vazia ou tem 3 caracteres ou menos.";

}
?>