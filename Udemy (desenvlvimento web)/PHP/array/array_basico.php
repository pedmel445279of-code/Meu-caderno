<html>

<head>
    <meta charset="UTF-8">
    <title>Curso PHP</title>
</head>

<body>
    <?php
/*
       //sequencia (numericos)
    //$lista_frutas = ['banana','maçã','morango','uva'];
    $lista_frutas = array('banana','maçã','morango','uva');

    //adicionando mais um item no array;
    $lista_frutas[nomeArray] = 'itemNovoDoArray';
    $lista_frutas[] = 'abacaxi';



    var_dump($lista_frutas);
    echo '<hr/>';
    print_r($lista_frutas);
*/

        //Associativos 

    $lista_frutas = array(
    'a' => 'banana',
    'b' =>'maçã',
    'c' =>'morango', 
    'd' =>'uva',
    'e' => 'abacaxi');

    echo '<pre>';
    echo '<br/>';
    var_dump($lista_frutas);
    

    
    ?>
</body>

</html>