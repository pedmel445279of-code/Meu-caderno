<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funçãoes</title>
</head>
<body>
   
   <?php

    $num = 7.3;
    $num1 = -4.3;
    $num2 = 9.99999;
   
    //ceil($numero) → Arredonda o valor para cima.


    echo ceil($num). '<br/>';
    echo ceil($num1);

    //floor($numero) → Arredonda o valor para baixo.
    echo floor($num). '<br/>';
    echo floor($num1). '<br/>';
    echo floor($num2). '<br/>';
    

    //round($numero) → Arredonda o valor com base nas casas decimais.

    echo round($num). '<br/>';
    echo round($num1). '<br/>';
    echo round($num2). '<br/>';

    //rand() → Gera um inteiro aleatório.

    echo rand(100, 1000/*valor inicial, final*/). '<br/>';
    echo getrandmax(). '<br/>'; //com esse comando voce descobre o valor maximo que pode chegar.

    //sqrt($numero) → Retorna a raiz quadrada.

    echo sqrt($num2). '<br/>';

   ?>

</body>

</html>