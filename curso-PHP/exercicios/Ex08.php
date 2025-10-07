<?php

$hora = 00;

if($hora >= 13 && $hora <= 18){
    echo "Boa tarde!";
}elseif($hora >=07 && $hora <= 12){
    echo "Bom Dia!";
}else{
    echo "Boa Noite!";
}