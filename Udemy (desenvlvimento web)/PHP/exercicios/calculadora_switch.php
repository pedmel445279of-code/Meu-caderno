
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <?php

        function calculadora($numero, $numero1, $operador){
            

            switch($operador){
                case '+':
                    return ($numero + $numero1);
                break;
                case '-':
                    return ($numero - $numero1);
                break;
                case '*':
                    return ($numero * $numero1);
                break;
                case '/':
                    if ( $numero1 === 0) {
                        return 'O némerador não pode ser zero';
                    }else{
                        return ($numero / $numero1);
                    }
                 break;
                 default:
                    return 'Operação inválida!';
            }
        }

        echo calculadora(12, 5, '-') . '<br/>';
        echo calculadora(6172, 394,'+') . '<br/>';
        echo calculadora(1231, 4231, '*') . '<br/>';
        echo calculadora(0, 1,'/') . '<br/>';
        echo calculadora(123, 0 ,'/') . '<br/>';
            
        


    ?>
    
</body>
</html>