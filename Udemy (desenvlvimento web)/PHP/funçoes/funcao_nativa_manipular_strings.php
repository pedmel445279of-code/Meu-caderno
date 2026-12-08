<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <?php

    $texto = 'Curso Completo de PHP';

//- strtolower($texto) → Transforma todos os caracteres da string em minúsculos.

    echo $texto . '<br/>';
    echo strtolower($texto);

    echo '<br/> <hr>';

//- strtoupper($texto) → Transforma todos os caracteres da string em maiúsculos.

    echo $texto .' <br/>';
    echo strtoupper($texto);

    echo '<br/><hr>';

//- ucfirst($texto) → Transforma o primeiro caractere da string em maiúsculo.

    echo $texto . '<br/>';
    echo ucfirst($texto);

    echo '<br/> <hr>' ;

//- strlen($texto) → Conta a quantidade de caracteres de uma string.

    echo $texto . '<br/>';
    echo strlen($texto);

    echo '<br/> <hr>' ;

//- str_replace(<procura por>, <substitui por>, $texto) → Substitui uma cadeia de caracteres por outra dentro de uma string.

    echo $texto . '<br/>';
    echo str_replace('PHP', 'JavaScript', $texto);

    echo '<br/> <hr>' ;

//- substr($texto, <posição inicial>, <quantidade de caracteres>) → Retorna parte de uma string.

    echo $texto . '<br/>';
    echo substr($texto ,1 , 4);
    echo'<br/>';
    echo substr($texto ,6 , 8);

    echo '<br/> <hr>' ;


    ?>
</html>