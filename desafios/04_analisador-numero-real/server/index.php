<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-server2.css">
    <title>Analisador de Números Reais</title>
</head>
<body>
    <main>
        <h1>Analisador de Números Reais</h1>
        <?php 
            $num = $_POST["n"] ?? 0;
            echo "<p> Analisando o número <strong>" . number_format($num, 3, ",", ".") . "</strong> informado pelo usuario: </p>";
            $int = (int) $num;
            $fra = $num - $int;

            echo "<ul><li> A parte inteira do número é <strong>" . number_format($int, 0, ",", ".") . "</strong></li>";

            echo "<li> A parte fracionária do número é <strong>" . number_format($fra, 3, ",", ".") . "</strong></li></lu>";
        ?>

        <button onclick= "javascript:history.go(-1)"> Voltar</button>

    </main>    
</body>
</html>