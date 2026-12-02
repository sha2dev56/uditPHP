<?php

if( @mail('luis.richart@udit.es', 'Asunto', 'Mensaje')) {
    echo "El mensaje se ha enviado correctamente";
} else {
    echo "El mensaje no se ha podido enviar";
}

function escribirFecha(){
    echo "Hoy es " . date('l');
}
escribirFecha();
?>