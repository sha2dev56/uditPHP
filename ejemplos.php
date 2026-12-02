<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ejemplo de PHP</h1>

    <h2>Primera prueba de PHP</h2>

    <h3>21 de octubre de 2026</h3>
    
    <p>
        <?php  
        echo 'Hola mundo<br>';
        echo "David Fraile Garcia";
        echo "<h3>de madrid al cielo</h3>";
        ?>
    </p>
    <p>
        <?php
        print(date("l, d, F, Y"));

        ?>
    </p>
    <?php
    include("03-anuncio.html")
    ?>

    <p>
        <?php
        if (copy('anuncio.gif', 'archivo-copiado.gif'))
            { echo "El archivo se ha copiado con exito";}
        else { echo 'ERROR';}
        ?>
    </p>

</body>
</html>