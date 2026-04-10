<?php

$numeros = [13, 28, 2, 17, 9];
$numero_mayor = $numeros[0];

foreach ($numeros as $n){
    if ($n > $numero_mayor){
        $numero_mayor = $n;
    }
}

echo 'el numero mayor es: ' . $numero_mayor;