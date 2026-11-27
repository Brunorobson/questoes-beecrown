<?php

$n = intval(fgets(STDIN));
$numeros = [];
$distancia=0;

for ($i=0; $i < $n; $i++) {
    $in = trim(fgets(STDIN));
    $numeros = explode(" ", $in);

    $tempo = $numeros[0];
    $velocidade = $numeros[1];

    $distancia += ($tempo * $velocidade);
}

echo $distancia . "\n";