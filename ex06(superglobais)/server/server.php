<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-server.css">
    <title>Superglobais</title>
</head>

<body>

    <h1>Superglobais</h1>

    <?php 
    setcookie ("dia-da-semana", "segunda", time() + 3600); 
    session_start();
    $_SESSION["teste"] = "Session-Funcionando";
    ?>
//-------
       <section>
        <pre>
    <?php
    echo "<h2>Superglobal GET</h2>";
    var_dump($_GET);
    ?>
    </pre>
    </section>
//------
    <section>
        <pre>
    <?php
    echo "<h2>Superglobal POST</h2>";
    var_dump($_POST);
    ?>
    </pre>
    </section>
//-------
    <section>
        <pre>
    <?php
    echo "<h2>Superglobal REQUEST</h2>";
    var_dump($_REQUEST);
    ?>
    </pre>
    </section>
//--------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal COOKIE</h2>";
    var_dump($_COOKIE);
    ?>
    </pre>
    </section>
//-------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal FILES</h2>";
    var_dump($_FILES);
    ?>
    </pre>
    </section>
//------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal SESSION</h2>";
    var_dump($_SESSION);
    ?>
    </pre>
    </section>
//------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal ENV</h2>";
    var_dump($_ENV);
    ?>
    </pre>
    </section>
//------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal SERVER</h2>";
    var_dump($_SERVER);
    ?>
    </pre>
    </section>
//-------
     <section>
        <pre>
    <?php
    echo "<h2>Superglobal GLOBALS</h2>";
    var_dump($GLOBALS);
    ?>
    </pre>
    </section>
//--------


</body>

</html>