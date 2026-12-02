
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <?php



echo "<select name='cita'>";
for($x=1; $x <=7; $x++) {
    echo "<option>". date('d M y', strtotime("+$x day")) . "</option>";
}

echo "</select>";
$filas =6;
$columnas = 7;

echo "<table>";
for($f=1;$f<=$filas;$f++){
    echo "<tr>";
    for($c=1;$c<=$columnas;$c++){
        echo "<br>$f - $c";
        echo "<td>";
    }    
}
echo "</table>"; 
?>
<br><br>

<?php
    if (!$_POST) { ?>

        <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
            Edad
            <input type="number" name="edad" required><br>
            <input type="submit" value="Ver su tabla de multiplicar">
        </form>

    <?php } else {
        $num = $_POST["numero"];

        for($i=1;$i<=10;$i++){
            echo "<p>$num x $i = " . $num*$i ." </p>";
        }
    }
?>
</body>
</html>
