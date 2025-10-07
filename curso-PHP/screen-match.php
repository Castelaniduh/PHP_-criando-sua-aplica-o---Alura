<?php

echo "Bem-vindo(a) ao Scree Match!!\n";


$nomeFilme = "Top Gun - Maverick";


$anoLancamento = 2022;

$quantidadeDeNotas = $argc - 1;
$notas = [];


for($contador = 1; $contador < $argc; $contador++){
    $notas[] = (float) $argv[$contador];
}

#$somaDeNotas = 0;
#foreach($notas as $nota){
#    $somaDeNotas += $nota;
#}


$notaFilme =  array_sum($notas) / $quantidadeDeNotas;
$planoPrime = true;

$incluidoNoPlano = $planoPrime || $anoLancamento < 2020;


echo "Nome do filme: " . $nomeFilme . "\n";
echo "Nota do filme: $notaFilme \n";
echo "Ano de lançamento: $anoLancamento \n";

if ($anoLancamento > 2022){
    echo "Esse filme e um lancamento\n";
}elseif($anoLancamento >202 && $anoLancamento <= 2022){
    echo "Esse filme ainda e novo\n";
}else {
    echo "Esse filme nao e um lancamento\n";
}


$genero = match ($nomeFilme) {
    "Top Gun - Maverick" => "acao",
    "Thor: Ragnarok" => "super-heroi",
    "Se beber nao case" => "comedia",
    default => "Genero desconhecido",
};

echo "O genero do filme e: $genero\n";


$filme = [
    'nome' => "Thor: Ragnarok",
    'ano' => 2021,
    'nota' => 7.8,
    'genero' => "Super-heroi",
];
