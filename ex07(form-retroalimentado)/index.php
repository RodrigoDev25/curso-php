<!DOCTYPE html>
<html lang="pt=br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v2">
    <title>Form Retro-Alimentado</title>
</head>

    <body>

     <h1>Form Retro-Alimentado</h1>

     <?php
         $valor1 = (int) ($_POST["v1"] ?? 0);
         $valor2 = (int) ($_POST["v2"] ?? 0);
         $resultado = (int) ($valor1 + $valor2);
    ?>

    <main>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="v1">Número 1</label>
            <input type="number" name="v1" id="v1" placeholder="0" value="<?= $valor1?>">

            <label for="v2">Número 2</label>
            <input type="number" name="v2" id="v2" placeholder="0" value="<?= $valor2?>">

            <button type="submit">Somar</button>
        </form>

        <section>
            <?="Número 1 + Número 2 = " . $resultado ?>
        </section>

    </main>
    </body>
</html>