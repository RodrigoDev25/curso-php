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

    <!-- Cria um link que recarrega a mesma página enviando "?rodar" no final da URL -->
    <a href="?rodar" class="botao-php"><button>Gerar Número</button></a>

    <!-- Cria um link que volta para a página inicial limpa (sem o "?rodar" na URL) -->
    <a href="http://127.0.0.1/curso-php/desafios/02_numero-aleatorio/" class="botao-php"><button>Zerar</button></a>
    <?php
    // Cria uma variável vazia apenas para ser usada depois
    $click = "";

    // Cria a função responsável por sortear e exibir o número
    function ligar_aleatorio()
    {
        // Sorteia um número aleatório entre 1 e 100 e guarda na variável $numero
        $numero = mt_rand(1, 100);

        // Mostra o número sorteado na tela dentro de um título <h3>
        echo "<br> <h3> $numero </h3> <br>";
    }

    // Verifica se o parâmetro "rodar" existe na URL (isset)
    if (isset($_GET['rodar'])) {
        // Se existir, executa a função "ligar_aleatorio" que gera e mostra o número
        $click = ligar_aleatorio();
    }

    ?>

    <!-- Nota: Apenas os comentários deste arquivo e o arquivo style.css foram gerados por IA. -->
</body>

</html>