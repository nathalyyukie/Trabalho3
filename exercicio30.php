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
Descritivo: Verifique se NÃO é fim de semana (usando operador lógico NOT) 
*******************************************************************************/


//A variavel que define o dia.
$dia = "sabádo";

//Verifica se o dia é diferente de sabado e domingo.
if ($dia != "sabádo" && $dia != "domingo"){

    //O que aparece caso o dia é diferente de sabado e domingo.
    echo "Não é fim de semana";

}else {

    //O que aparece se o dia é ou sabado ou domingo.
    echo "É fim de semana";

}







?>