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
Descritivo: Crie um ternário que retorne "Aprovado" se nota >= 7, senão "Reprovado" 
*******************************************************************************/

$nota = 6; // Nota do aluno

// Operador ternário para verificar se está aprovado
$resultado = ($nota >= 7) ? "Aprovado" : "Reprovado";

echo "Resultado: " . $resultado;
?>
