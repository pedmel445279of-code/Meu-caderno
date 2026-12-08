<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funçãoes</title>
</head>
<body>
   
<?php

    //date(formato) → Recupera a data atual.

    /*
    Os tokens mais utilizados no dia a dia são:
    - d/m/Y → Data completa.
    - H:i:s → Horário completo.
    - d/m/Y H:i:s → Data e horário.
    */

    //--------------antes do time_zone---------------

    echo date('d/m/Y');

    echo '<br>';

    echo date('H:i:s');

    echo '<br>';

    echo date('d/m/Y H:i:s');

    echo '<br>';

    //date_default_timezone_get(timezone) → Recupera o timezone default da aplicação(o horario e a dia do seu pais).

    echo date_default_timezone_get();

    echo '<br>';

    //date_default_timezone_set(timezone) → Atualiza o timezone default da aplicação.

    //--------------depois do time_zone corrigido para SP---------------

    echo date_default_timezone_set('America/Sao_Paulo');

    echo '<br>';

    echo date('d/m/Y');

    echo '<br>';

    echo date('H:i:s');

    echo '<br>';

    echo date('d/m/Y H:i:s');

    echo '<br>';


    //strtotime(data) → Transforma datas textuais em segundos.
        /*
        1) Extrai os segundos das tadas que voce deseja extrair;
        2) Use o strtotime() para transformar a data sem segundos;
        3) Faça uma subtração da tada maior com a menor;
        4) Pege o resultado e multiplique pela quantidade de dias ou minutos que voce deseja estrair;

        ATENÇÂO: As tadatas tem que ser calculada pelo padrão americano (ano/mes/dia);

        */

    $data_inicial = '2020-02-22';
    echo '<br>';
    $data_final = '2026-07-12';

    echo '<br>';

    $data_inicial = strtotime($data_inicial);
    echo '<br>';
    $data_final = strtotime($data_final);
    echo '<br>';

    echo 'Quantidade de segundos da tada 2020-02-22: '.  $data_final;
    echo '<br>';
    echo 'Quantidade de segundos da tada 2020-02-22: ' . $data_inicial;
    echo '<br>';


    //obs(): Extrai o valor absoluto.

    $diferenca_time = $data_final - $data_inicial;
 
    echo '<br>';

    echo 'Diferença de valor entre as datas: '.$diferenca_time;//valor ja extraido 
    echo '<br>';
    echo '<br>';

    $segundos_existente_dia = 60 * 60 * 24;
    
    echo $segundos_existente_dia;

    echo '<br>';

    $valor_final = $diferenca_time/$segundos_existente_dia ;

    echo '<br>';

    echo $valor_final . ' Dias';




?>

</body>

</html>