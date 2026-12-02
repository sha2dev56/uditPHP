<?php
print ('Hola ' . $_REQUEST['nombre']);

echo('<br> Bienvenido a ' . $_REQUEST['ciudad']);

echo("<br> Naciste el {$_REQUEST['nacimiento']} ");

$anual = $_REQUEST['sueldo'] * 12;

echo("<br> Tu sueldo anual es $anual € ");


?>