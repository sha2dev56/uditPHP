<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoformulario</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Autoformulario</h1>

    <?php
    if (!$_POST) { ?>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            Edad
            <input type="number" name="edad" required><br>
            <input type="submit" value="enviar">
        </form>

    <?php } else { ?>
        <p>
            Usted tiene <?= $_POST['edad'] ?> años. <br> Espere un momento...
        </p>
    <?php
    $edad = $_POST['edad'];

    if($edad >= 18) {
        header('Location: http://www.playboy.com');
    }else {
        header('Location: http://www.disney.com');
    }
    } ?>
</body>

</html>