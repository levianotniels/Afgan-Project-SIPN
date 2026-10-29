<?php
global $koneksi, $host, $user, $pass, $db;

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pak_gugun";

if (!isset($koneksi) || !$koneksi || !($koneksi instanceof mysqli)) {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
}

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$GLOBALS['koneksi'] = $koneksi;
$GLOBALS['host'] = $host;
$GLOBALS['db'] = $db;
?>
