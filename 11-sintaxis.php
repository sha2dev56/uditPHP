<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Sintaxis PHP</h1>
    <p>
        <?php
        echo 'Este texto está creado por  PHP'
        ?>
    </p>
    <?php
    $filas = 5;
    $columnas = 4;
    ?>

    <table style="border: 1px solid grey; border-spacing: 5px">

    <?php for ($f=1; $f <= $filas; $f++) { ?>
    <tr>
        <?php for ($c=1; $c <= $columnas; $c++) { ?>
        <td>
            <?php
            print ('f'. $f.'-'. 'c'.$c);
            ?>
        </td>
        <?php }?>
    </tr>
    <?php }
    ?>
       
    </table>
</body>
</html>