<html>

<head>
    <meta charset="UTF-8">
    <title>Curso PHP</title>
</head>

<body>

    <?php
        $list_coisa = array();
        //$list_coisa = []


        //Adicionando um array dentro do outro:
        //list_coisas['nomeArray] = arrayNovo ou nomeDoNovoArray
        $list_coisa['frutas'] = array(1 =>'banana',2 =>'maça',3 =>'morango',4 =>'uva',5 =>'acabaxi',6 =>'melão');
        $list_coisa['pessoas'] = array(1=> 'João', 2=> 'Pedro', 3=> 'Maria');

        echo '<pr>';
        print_r($list_coisa);
        echo '<pre>';

        //localizandos dados especificos:
        //$nomeDoArrayGeral['nomeArray'][associaçãoArray/identificadoArray]
        echo '<hr/>';
        echo $list_coisa['frutas'][3];
        echo '<br/>';
        echo $list_coisa['pessoas'][2];
    ?>

</body>

</html>