<?php

$n = (int) fgets(STDIN);

$frase = strtoupper("LIFE IS NOT A PROBLEM TO BE SOLVED");

for($i = 0; $i < $n; $i++){
    echo $frase[$i];
}

echo "\n";