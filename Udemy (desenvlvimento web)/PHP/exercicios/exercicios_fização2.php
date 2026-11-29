<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

function impostoRenda($salario){

    if ($salario <= 1903.98) { 
        echo('Imposto de renda Isento <br/>');

    } else if ($salario <= 2826.65) {
        $aplicarImposto = $salario * 0.075;
        echo('Cobrança de 7,5% sobre seu salário! <br/>');
        echo($aplicarImposto);

    } else if ($salario <= 3751.05) {
        $aplicarImposto = $salario * 0.15;
        echo('Cobrança de 15% sobre seu salário! <br/>');
        echo($aplicarImposto);

    } else if ($salario <= 4664.68) {
        $aplicarImposto = $salario * 0.225;
        echo('Cobrança de 22,5% sobre seu salário! <br/>');
        echo($aplicarImposto);

    } else {
        $aplicarImposto = $salario * 0.275;
        echo('Cobrança de 27,5% sobre seu salário! <br/>');
        echo($aplicarImposto);
    }
}

impostoRenda(4214);

?>
</html>