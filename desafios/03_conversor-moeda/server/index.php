<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moeda Convertida</title>
</head>
<body>
    <h1>Moeda Convertida</h1>

    <?php

$vMoeda = 0;
$real = 120;
$dolar = 0;
//Argumentos: país - Numero a ser formatado - sigla da moeda 
$padraoX = numfmt_create("pt-BR", NumberFormatter::CURRENCY);


//Argumentos: Variavel padrão - valor - moeda 
echo numfmt_format_currency($padraoX, $real, "BRL" );


?>
</body>
</html>