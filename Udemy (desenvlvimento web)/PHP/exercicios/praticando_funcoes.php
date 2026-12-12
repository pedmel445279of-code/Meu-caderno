<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>

    <?php

    

        function verificarNumero($numero) {
            
            if($numero < 0 ){
                return 'O némero é negativo!';
            } else if($numero == 0){
                return 'O número é neutro!';
            } else {
                return 'Número positivo!';
            }
        }
        
        echo verificarNumero(0) . '<br/>';
        echo verificarNumero(-10) . '<br/>';
        echo verificarNumero(40) . '<br/>';
        echo verificarNumero(43240) . '<br/>';
        echo verificarNumero(-34255320) . '<br/>';
    ?>




</body>
</html>