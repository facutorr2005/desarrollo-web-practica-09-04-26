<?php

$palabra = 'Las Vacas Tambien Vuelan';
$vocales = 0;

for ($i = 0; $i<strlen($palabra); $i++) {
    if($palabra[$i] == 'a' || $palabra[$i] == 'e' || $palabra[$i] == 'i' || $palabra[$i] == 'o' || $palabra[$i] == 'u'){
        $vocales++;
    } 
}

echo 'la cantidad de vocales es =' . $vocales;