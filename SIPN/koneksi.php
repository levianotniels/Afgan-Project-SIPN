<?php
$username = "root";
$password = "";
$hostname = "localhost";
$data = "pak_gugun";

$koneksi = mysqli_connect($hostname, $username, $password, $data);

if ($koneksi) {
    echo "koneksi berhasil";
}
else{
    echo "koneksi gagal";
}
?>