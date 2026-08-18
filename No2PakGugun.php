<?php

$angka = [
    [21,25],
    [31,35],
    [41,45]
];

$i = 0;
while ($i < count($angka)){
    $b = 0;
    while($b < count($angka[$i])){
        echo $angka[$i][$b] . " ";
        $b++;
    }
    echo "<br>";
    $i++;
}
?>