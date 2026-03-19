<?php 

function adicionarBonus (&$Salario) {
    $Salario += 500;
}
$meuSalario = 3000;

// Note que passamos a variável normalmente,
// mas a definição de função tem o '&'


adicionarBonus($meuSalario);

echo "Novo salário: " . $meuSalario;


?>