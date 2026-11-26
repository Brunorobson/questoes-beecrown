<?php 

$n = intval(fgets(STDIN));
$palavras = [];

for ($i = 0; $i < $n; $i++) {
    $a = trim(fgets(STDIN));

    $palavras = explode(" ", $a);

    for ($k = 0; $k < count($palavras); $k++) {
    for ($tam = 0; $tam < count($palavras)-1; $tam++){
        if (strlen($palavras[$tam]) < strlen($palavras[$tam + 1])){
            $aux = $palavras[$tam];
            $palavras[$tam] = $palavras[$tam + 1];
            $palavras[$tam + 1] = $aux;
        }
    }
    }

echo implode(" ", $palavras) . "\n";
}

