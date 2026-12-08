<html>

<head>
    <meta charset="UTF-8">
    <title>Curso PHP</title>
</head>

<body>
    <?php

    //metodos de pesquisa do array:

        //in_array() -> true ou false para a existencia do que está.
        //array_seatch() -> Retorna o indice do valor pesquisado dentro do array

    $lista_frutas = array('Banana','Uva','Maça','Melão',);
    
    echo '<pre>';
    print_r($lista_frutas);
    echo '<pre>';

    //$existe =  in_array('Maça', $lista_frutas);
    //true -> texto = 1;
    //false-> texto = vazio;

    $existe = array_search('Uva', $lista_frutas);

    echo $existe;
    /*
    if($existe){
        echo 'Existe no Array';
    }else{
        echo 'Não existe no Array';
    }*/

    $lista_coisas=[
    'frutas' => $lista_frutas,
    'pessoas'=> ['João' ,'Maria']
    ];

    echo '<pre>';
    print_r($lista_coisas);
    echo '<pre>';

    echo in_array('João', $lista_coisas);

    ?>
</body>

</html>