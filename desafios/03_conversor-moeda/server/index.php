<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-server1.css">
    <title>Moeda Convertida</title>
</head>

<body>
    <h1>Moeda Convertida</h1>

    <?php

        $inicio = date('m-d-Y', strtotime("- 7 days"));//captura 7 dias atras
        $fim = date('m-d-Y'); //captura data de hoje

        // Endereço de api da pagina (json) salva em variavel
        $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\''. $inicio .'\'&@dataFinalCotacao=\''. $fim .'\'&$top=1&$format=json&$select=cotacaoCompra';

        // Busca dados em formato JSON na variavel
        $dados = json_decode(file_get_contents($url), true);

        $vCotacao = $dados["value"][0]["cotacaoCompra"]; //cotação api 

        $real = !empty($_POST["valor"]) ? $_POST["valor"] : 0; //valor em Real
        $dolar = $real / $vCotacao; //valor em Dolar

        // Convertendo para o padrão monetário brasileiro. Função numfmt dentro da biblioteca intl:
        //--Argumentos: país - Numero a ser formatado - sigla da moeda 
        $padraoX = numfmt_create("pt-BR", NumberFormatter::CURRENCY);
        //--Argumentos: Variavel padrão - valor - moeda 
        $real = numfmt_format_currency($padraoX, $real, "BRL");
        $vCotacao = numfmt_format_currency($padraoX, $vCotacao, "BRL");
        $dolar = numfmt_format_currency($padraoX, $dolar, "USD");

        echo "Cotação do Dolar hoje é de " . $vCotacao . "<br>";
        echo "Tenho " . $real . "<br>";
        echo "Convertido em Dolar fica " . $dolar . "<br>";
    ?>
    <a href="../"> <button>Voltar</button> </a>
</body>

</html>