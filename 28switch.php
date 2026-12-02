
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Días del mes</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <?php
    if (!$_POST) { ?>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            Mes
            <input type="number" name="mes" min="1" max="12" required>
            <br>
            <input type="submit" value="Enviar">
        </form>

    <?php
    } else {

        $dia = 0;

        switch ($_POST['mes']) {
            case 1: $dia = 31; break;
            case 2: $dia = 28; break;
            case 3: $dia = 31; break;
            case 4: $dia = 30; break;
            case 5: $dia = 31; break;
            case 6: $dia = 30; break;
            case 7: $dia = 31; break;
            case 8: $dia = 31; break;
            case 9: $dia = 30; break;
            case 10: $dia = 31; break;
            case 11: $dia = 30; break;
            case 12: $dia = 31; break;

            default:
                echo "El mes introducido no es válido";
                break;
        }
        echo "El mes tiene {$dia} días";
    }
    ?>
</body>

</html>
