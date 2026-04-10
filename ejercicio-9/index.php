<?php

$num1 = 82;
$num2 = 3;

$operacion = '-';

if($operacion == '+'){
    echo $num1 + $num2;
}elseif($operacion == '-'){
    echo $num1 - $num2;
}elseif($operacion == '*'){
    echo $num1 * $num2;
}elseif($operacion == '/'){
    if($num2 != 0){
        echo $num1 / $num2;
    }else {
        echo 'No se puede dividir por 0, burro.';
    }
}