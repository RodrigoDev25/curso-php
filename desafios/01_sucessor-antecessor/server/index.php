<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-server.css">
    <title>Sucessor / Antecessor</title>
</head>

<body>
    <?php
    $number = !empty($_POST["numero"]) ? $_POST["numero"] : "Número não enviado";

    echo "<h1>Resultado Final </h1>";

    if ($number == "Número não enviado") {
        echo "Número não enviado";
    } else {
        echo "O número enviado é $number <br> Seu sucesso é " . $number + 1 . ".<br> Seu antecessor é " . $number - 1;
    }
    echo "<br>";
    ?>
    <a href="../">Voltar</a>
</body>

</html>