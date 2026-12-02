<?php
$size = 1;

while($size < 6) {
    echo "<h$size> Titular de tipo $size </h$size>";
    $size++;
    if($size == 4){
        break;
    };

    $tamanio=1;
    while($tamanio <=6) {
       if($tamanio ==4) continue;
       echo "<h$tamanio> Titular de tipo $tamanio </h$tamanio>";
       $tamanio++;
    };

}   
