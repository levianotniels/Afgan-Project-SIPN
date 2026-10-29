<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) && !isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Mengarahkan ke index.php yang merupakan dashboard utama yang kaya fitur
header("Location: index.php");
exit;
?>
