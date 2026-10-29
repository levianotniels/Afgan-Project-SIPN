<?php
// Forwarder kompatibilitas aksi_tambah_mapel.php
if (isset($_GET['id'])) {
    require_once __DIR__ . '/edit_mapel.php';
} else {
    require_once __DIR__ . '/aksi_mapel.php';
}
?>    