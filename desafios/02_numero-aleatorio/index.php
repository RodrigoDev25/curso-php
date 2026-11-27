<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Número Aleatório</title>
</head>

<body>
    <h1>Número Aleatório</h1>


 <a href="?acao=rodar" class="botao-php"><button>Gerar Número</button></a>
  <a href="http://127.0.0.1/curso-php/desafios/02_numero-aleatorio_/" class="botao-php"><button>Zerar</button></a>
    <?php

    $click = "";

    if (isset($_GET['acao']) && $_GET['acao'] === 'rodar') {
        $click = ligar_aleatorio();
    }

    function ligar_aleatorio()
    {
        $numero = rand(1, 100);
        echo " <br> <h3> $numero </h3> <br>";
    }
    ?>

</body>

</html>