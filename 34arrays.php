
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .actual {
            background: blue;
            color: white;
        }
        a{
            padding: 6px 12px;
        }
    </style>
</head>
<body>
<h3> Array sin claves </h3>
</body>
<?php
$pedidos = ['#101', '#102', '#103', '#104', '#105', '#109'];
echo "<p>El primer pedido a preparar es el  $pedidos[0] </p>";
echo " <p> El segundo pedido a preparar es el $pedidos[1] </p>";
$ultimoPedido = $pedidos[count($pedidos) - 1];
echo " <p> El último pedido a preparar es el $ultimoPedido </p>";
?>
<h3>Array asociativo</h3>
<?php
$menu = [
    'Inicio' => 'index.php',
    'Servicios' => 'servicios.php',
    'Este mismo' => '34arrays.php',
    'Productos' => 'productos.php',
    'Contacto' => 'contacto.php'
];
$actual = basename($_SERVER['PHP_SELF']);

echo "<nav>";

foreach ($menu as $texto => $url) {
    $clase = ($url == $actual) ? "class='actual'" : "";
    echo "<a href='$url' $clase>$texto</a><br>";
};
echo "</nav>";

?>
