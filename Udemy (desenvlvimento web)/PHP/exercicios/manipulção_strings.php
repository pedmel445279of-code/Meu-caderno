<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    //Transformado em minutsculos
    
    $nome = 'PEDRO HENRIQUE ESTA ESTUDANDO PHP';
    $dados = 'desenvolvimento de sistemas';
    $linguagens = 'php é uma linguagem de programação';
    $frase = 'Estou aprendendo PHP.';

    echo strtolower($nome); //Letras com acento ele esse comando não detecta
    echo '<br/>';
    echo  strtoupper($dados);
    echo '<br/>';
    echo ucfirst($linguagens);
    echo '<br/>';
    echo 'A frase: '.$frase.' Possuie ' . strlen($frase) . ' caracter.';
    echo '<br/>';
    echo str_replace('PHP', 'MySQL' , $frase)
    ?>


</body>
</html>