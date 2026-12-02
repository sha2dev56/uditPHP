<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peso ideal</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Peso ideal</h1>
    <?php
    if (!$_POST) { ?>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            <p>Género</p>
            <label>
                Mujer
                <input type="radio" name="sexo" value="mujer" required checked><br>
                Hombre
                <input type="radio" name="sexo" value="hombre" required><br>
            </label>
            Altura
            <input type="number" name="altura" value="100" required><br>
            Peso
            <input type="number" name="peso" value="30" required><br>
            <label>
                Tengo una enfermedad que afecta a mi peso
                <input type="checkbox" name="enfermedad"><br>
            </label>
            <input type="submit" value="Enviar">
        </form>
    <?php } else {

        $sexo = $_POST['sexo'];
        $peso = $_POST['peso'];
        $altura = $_POST['altura'];

        if(isset($_POST['enfermedad'])){
            echo 'Usted tiene una enfermedad que afecta al peso.';
        } else if ($sexo == 'mujer') {

            $pesoIdeal = $altura - 100;
            $diferencia = $pesoIdeal - $peso;

            if ($diferencia == 0) {
                echo 'Está en su peso ideal';
            } else if ($diferencia > 0) {
                echo 'Está delgada. Tiene que ganar ' . $diferencia . ' kg';
            } else {
                echo 'Tiene sobrepeso. Tiene que perder ' . abs($diferencia) . ' kg';
            }
        } else if ($sexo == 'hombre') {

            $pesoIdeal = $altura - 110;
            $diferencia = $pesoIdeal - $peso;

            if ($diferencia == 0) {
                echo 'Está en su peso ideal';
            } else if ($diferencia > 0) {
                echo 'Está delgado. Tiene que ganar ' . $diferencia . ' kg';
            } else {
                echo 'Tiene sobrepeso. Tiene que perder ' . abs($diferencia) . ' kg';
            }
        }
    }
    ?>
</body>

</html>