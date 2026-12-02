<?php

//$miDato = 3 + 5;
//$miDato = 3 - 5;
//$miDato = 3 * 5;
//$miDato = 3 / 5;
//$miDato = 3 % 5;
//$miDato = (3 + 5) * 2;

//$miDato = 3;
//++$miDato;
//$miDato++;

$numA = 3;
$numB = 5;


echo "El valor de A es: " . ++$numA; //preincremento
echo "<br> El valor de B es: ".  $numB++; //postincremento

/**********************/
//OPERADORES DE ASIGNACIÓN
$numeroC = 7;
//$numeroC += 5; //Suma abreviada
$numeroC -= 2; //Resta abreviada
echo "<br>El valor de C es: $numeroC";

$text1 = "Hola" . "¿Qué tal?";

$poema = "<br>" . "Con cien cañones por banda";
$poema .= "<br>" . "Viento en popa a toda vela";
$poema .= "<br>" . "No corta el mar si no vuela";
$poema .= "<br>" . "Un velero bergantil";

echo "<br>$text1";
echo $poema;
?>