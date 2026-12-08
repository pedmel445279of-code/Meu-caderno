<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funçãoes</title>
</head>
<body>
   

   <?php
    //Função - Introdução
    //Encapsular um bloco de codigo com um objetivo definido

    /void (sem retorno)
    function  exibirBoasVindas/*Nome da função começar com um verbo no infinitivo e um adjetivo sempre começando com a letra maiuscula.*/() {
        echo"Bem-Vindo ao curso PHP"; 
    };
    
        exibirBoasVindas();

    //return (com retorno)
    function calcularAreaTerreno($largura,$comprimento/*Parametros*/) {
        $area = $largura * $comprimento;
        return ($area);
    };
   ?>

</body>

</html>