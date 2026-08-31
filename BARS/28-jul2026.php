<?php

$angka = [
    0 => 10, 
    1 => 11,
    2 => 12
];

$angka = [10,11,12];

$a = 0;

while($a < count($angka)){
    echo "Angka : " . $angka[$a] .
    "<br>";
    $a++;
}

$angka = [
    [11,12,13,14,15]
    [21,22,23,24,25]
    [31,32,33,34,35]
];
$b = 0;
while($b < count($angka)){
    echo $angka[$b] . "<br>";
    $b++;
}