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
Descritivo: Teste se uma variável é diferente de null    
*******************************************************************************/


//Define a senha correta.
$senha = 1234;

//Verifica se senha é igual a null, se está correta ou incorreta. E diz algo na tela dependendo do resultado.
if ($senha == null) {

    echo "Não é possivel contabilizar uma senha vazia!";

} elseif ($senha === 1234) {
    
    echo "Senha correta!";

} else {
   
    echo "Senha incorreta!";

}

?>