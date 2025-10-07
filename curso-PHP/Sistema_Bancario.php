<?php

$titular = "Eduardo Castelani";
$Saldo = 1_000;
$opcao = 0; 

do {
    echo "********************** \n";
    echo "Titular: $titular\n";
    echo "Saldo: $Saldo\n";
    echo "********************** \n";
    echo "1. Consultar Saldo Atual \n";
    echo "2. Sacar Valor \n";
    echo "3. Depositar Valor \n";
    echo "4. Sair \n";
    $opcao = trim(fgets(STDIN));

    switch($opcao) {
        case 1:
            echo "Saldo Atual: $Saldo\n";
            break;
        case 2:
            echo "Valor para Saque: \n";
            $valor = (float) trim(fgets(STDIN));
            $Saldo -= $valor;
            echo "Novo Saldo: $Saldo\n";
            break;
        case 3:
            echo "Valor para Deposito: \n";
            $valor = (float) trim(fgets(STDIN));
            $Saldo += $valor;
            echo "Novo Saldo: $Saldo\n";
            break;
        case 4:
            echo "Saindo do Aplicativo!\n";
            break;
        default:
            echo "Opção inválida!\n";
            break;
    }
} while($opcao != 4);
