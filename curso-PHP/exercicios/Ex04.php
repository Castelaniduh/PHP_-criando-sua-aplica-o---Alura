<?php

$anoValor = 2100;

if ($anoValor % 4 == 0 && $anoValor % 100 != 0 || $anoValor % 400 == 0) {
    echo "O ano $anoValor é bissexto";
} else {
    echo "O ano $anoValor não é bissexto";
}
