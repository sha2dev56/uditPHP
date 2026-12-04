<?php
$totalCarrito = 0;
$minimoEnvioGratis = 50;
function agregarProducto($precio){

    $GLOBALS['totalCarrito'] += $precio;
    global $minimoEnvioGratis;
    $falta = $minimoEnvioGratis - $GLOBALS['totalCarrito'];

    if($falta <= 0){
        echo "<p> Envío gratis</p>";
} else {
        echo "<p>Faltan $falta € para envío gratis</p>";
    }
}
agregarProducto(100);
agregarProducto(10);
echo "<p>El total del carrito es: $totalCarrito €</p>";
?>