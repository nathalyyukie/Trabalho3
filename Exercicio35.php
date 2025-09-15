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
Descritivo: Faça um programa que mostre mensagem diferente para manhã, tarde e noite 
*******************************************************************************/

$hora = date("H"); // Pega a hora atual no formato 24h (00 a 23)

// Verifica o período do dia e exibe a mensagem apropriada
if ($hora >= 5 && $hora < 12) {
    echo "Bom dia!";
} elseif ($hora >= 12 && $hora < 18) {
    echo "Boa tarde!";
} else {
    echo "Boa noite!";
}
?>
