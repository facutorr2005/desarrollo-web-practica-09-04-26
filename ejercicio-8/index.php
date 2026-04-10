<?php

$numeros = [];

for ($i = 0; $i < 10; $i++){
    $numeros[] = rand(1, 100); 
}

foreach ($numeros as $n){
    echo $n . '<br>';
}