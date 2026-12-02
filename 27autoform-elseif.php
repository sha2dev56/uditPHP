<!DOCTYPE html>
<html lang="es">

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
            Nombre
            <input type="text" name="nombre" required><br>
            <label>
                Acepto las condiciones
                <input type="checkbox" name="condiciones"><br>
            </label>
            <input type="submit" value="Enviar">
        </form>
    <?php
    } else {

        if (!isset($_POST['condiciones'])) {
            echo "No has aceptado las condiciones.";
        } else {
            echo "Has aceptado las condiciones.<br>";
        }
        if (!empty($_POST['nombre'])) {
            echo "Tu nombre es {$_POST['nombre']}.";
        } else {
            echo "Nombre inválido";
        }
        if (!empty($_POST['edad']) && $_POST['edad'] > 0) {
            echo "Tu edad es: {$_POST['edad']}";
        } else {
            echo "Edad inválida";
        }
    }
    ?>

</body>

</html>