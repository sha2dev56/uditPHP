<?php

//Variables
$n1 = $_REQUEST['numero1'];
$n2 = $_REQUEST['numero2'];

//Operaciones
$suma = $n1 + $n2;
$multiplicacion = $n1 * $n2;

//Par / impar
$resto1 = $n1 % 2;
$resto2 = $n2 % 2;

if ($resto1 == 0){
    echo("<br>$n1 es par");
} else {
    echo("<br>$n1 es impar");
}

if ($resto1 == 0){
    echo("<br>$n2 es par");
} else {
    echo("<br>$n2 es impar");
}

//Número mayor
$mayor = "ninguno";
if($n1 > $n2) {
    $mayor = $n1;
}

if($n1 < $n2) {
    $mayor = $n2;
}



print("<br>El primer número es: $n1");
print("<br>El segundo número es: $n2");
print('<br>La suma es ' . $suma);
print('<br>La multiplicación es ' . $multiplicacion);
print("<br>El resto de dividir $n1 entre '2' es: $resto1");
print("<br>El resto de dividir $n2 entre '2' es: $resto2");
echo ("<br>El mayor es: $mayor")

?>