<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplos de if</title>
</head>

<body>
    <h1>Ejemplos de if</h1>
    <?php

    $temperatura = 35;
    echo ("<br>Temperatura = $temperatura");
    if ($temperatura > 30) {
        echo ("<br>Hace mucho calor");
    }
    $totalCarrito = 100;
    $descuento = ($totalCarrito * 10) / 100;
    $mensaje = ("<br>El total de tu carrito es $totalCarrito");

    if($totalCarrito >= 100){
        $totalCarrito -= $descuento;
        $mensaje .= (". Tienes un descuento del 10%, el total es: $totalCarrito");
    }
    echo ($mensaje);

    $passwordCorrecta = "Password123";
    $passwordEnviada = "Password123";

    if($passwordEnviada == $passwordCorrecta){
        echo("<br>Acceso permitido");
    } else{
        echo("<br>Acceso denegado");
    }

    $edad = 17;
    $mayoriaEdad = ($edad >= 18) ? "mayor de edad" : "Menor de edad";
    echo ("<br>$mayoriaEdad");

    $ciudad = "Leganes";
    if($ciudad == "Getafe" || $ciudad == "Leganes"){
        echo('<br>Tienes descuento');
    } else{
        echo('<br>No tienes descuento');
    }
    ?>
</body>

</html>