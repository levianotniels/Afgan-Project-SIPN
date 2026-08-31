<?php

$angka = [
    [],
    [31,32,33,34,35],
    []
];
$b = 0;
while($b < count($angka)){
    echo implode(" ", $angka[$b]) . "<br>";
    $b++;
}

?>