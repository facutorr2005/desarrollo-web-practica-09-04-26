<?php

$valor = 13;
echo 'La Tabla de multiplicar de ' . $valor . ' es:' . '<br>'; 
for ($i = 1; $i <= 10; $i++){
    echo 'x '. $i . ' = ' . $valor * $i . '<br>';
}