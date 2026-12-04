<?php

function calcularPrecioFinal($precioBase, $descuento = 0, $iva = 21){
    $precioConDescuento = $precioBase - ($precioBase * ($descuento / 100));
    $precioFinal = $precioConDescuento + ($precioConDescuento * ($iva / 100));
    return round ($precioFinal, 2);
}

$totalMonitor= calcularPrecioFinal(200);
echo "El precio final del monitor es: $totalMonitor <br>";

$totalCamiseta = calcularPrecioFinal(100, 14);
echo "El precio final de la camiseta es: $totalCamiseta <br> ";

$totalLibro = calcularPrecioFinal(100, 0, 10);
echo " <p>El precio final del libro es: $totalLibro </p> ";

$totalQueso = calcularPrecioFinal(35, 5, 4);
echo "<p>El precio final del queso es: $totalQueso </p> ";
?>