<?php

$numA = 8;
$numB = 8;

if ($numA > $numB) {
    echo "El nº $numA es el mayor";
} elseif($numA > $numB) {
    echo "El nº $numB es el mayor";
}else{
    echo "Los dos números son iguales";
}


$idioma = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
echo "<p>El idioma es $idioma </p>";

if($idioma == "en"){
    echo "Hello";
} elseif($idioma == "es"){
    echo "Hola caracola";
} else {
    echo "Bonjour";
}

?>