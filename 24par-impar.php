<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Par o impar</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Par o impar</h1>
    <?php
    if (!$_POST) { ?>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            Número
            <input type="number" name="numero" required><br>
            <input type="submit" value="enviar">
        </form>

    <?php } else {

        $resto = $_POST['numero'] % 2;

        if ($resto == 0) {
            echo "Es par";
        } else {
            echo "Es impar";
        }
    }
    ?>
</body>

</html>