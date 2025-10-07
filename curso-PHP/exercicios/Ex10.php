<?php

$Notas = [7, 5.4, 9];

$soma = array_sum($Notas);
$totalDeNotas = count($Notas);

$calculaNotas = $soma / $totalDeNotas;

if($calculaNotas >= 6){
    echo "Aprovado";
}elseif($calculaNotas <= 5){
    echo "Recuperacao";
}else{
    echo "Reprovado!";
}