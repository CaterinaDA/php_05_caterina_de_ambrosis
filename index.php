<?php

$numbers = [10, 7, 4, 23, 46, 31, 12, 58, 73];

$sum = 0;
$count = 0;

foreach ($numbers as $number) {
    if($number % 2 == 0){
        $sum += $number;
        $count++;
    }
}

if($count > 0){
    $average = $sum / $count;
    echo "La media e' $average";
}else{
     echo "Nessun numero pari";
}