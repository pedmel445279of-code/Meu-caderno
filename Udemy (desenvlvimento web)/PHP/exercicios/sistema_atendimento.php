
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ola mundo</title>
</head>
<body>

    <?php
    
        function atendimento($opcao) {
            
        if ($opcao >= 1 && $opcao <= 4) {
            switch($opcao){
                case 1: 
                    return 'Atendimento financeiro';
                break;
                case 2: 
                    return 'Atendimento técnico';
                break;
                case 3: 
                    return 'Atendimento comercial';
                break;
                case 4: 
                    return 'Encerrar atendimento';
                break;
                default:
                    return 'Opçoes invalidas';
            }
        } else {
            return 'Escolha um número entre 1 a 4';
        }
        }

        /*echo atendimento(1) . '<br/>';
        echo atendimento(2) . '<br/>';
        echo atendimento(3) . '<br/>';
        echo atendimento(4) . '<br/>';*/
        echo atendimento(5) . '<br/>';

    ?>
    
</body>
</html>