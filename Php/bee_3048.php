<?php 

$a = intval(fgets(STDIN));
$count = 0;
$c = 3;
for($i = 0; $i < $a; $i ++){
    $b = intval(fgets(STDIN));
    if($b != $c){
        $count++;
    }
    $c = $b;
}
echo $count . "\n";