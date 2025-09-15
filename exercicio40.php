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
Descritivo: Crie uma calculadora simples com switch case 
*******************************************************************************/

$n1 = 8;
$n2 = 2;
$op = '/'; // troque para +, -, * ou /

switch ($op) {
    case '+':
        $resultado = $n1 + $n2;
        echo "$n1 + $n2 = $resultado";
        break;

    case '-':
        $resultado = $n1 - $n2;
        echo "$n1 - $n2 = $resultado";
        break;

    case '*':
        $resultado = $n1 * $n2;
        echo "$n1 * $n2 = $resultado";
        break;

    case '/':
        if ($n2 == 0) {
            echo "Erro: divisão por zero";
        } else {
            $resultado = $n1 / $n2;
            echo "$n1 / $n2 = $resultado";
        }
        break;

    default:
        echo "Operador inválido";
}
