<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/koneksi.php';

// Cek apakah ID tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: tabel_mapel.php");
    exit;
}

// Ambil ID mapel
$id = (int) $_GET['id'];

// Hapus relasi di tabel nilai_rapor dan mengajar terlebih dahulu agar tidak terkendala foreign key
mysqli_query($koneksi, "DELETE FROM nilai_rapor WHERE mapel_id = $id");
mysqli_query($koneksi, "DELETE FROM mengajar WHERE mapel_id = $id");

// Hapus data mapel
$query = mysqli_query($koneksi, "DELETE FROM mapel WHERE id = $id");

// Cek hasil penghapusan
if ($query) {
    echo "<script>
            alert('Data mapel berhasil dihapus!');
            window.location.href = 'tabel_mapel.php';
          </script>";
    exit;
} else {
    $err = addslashes(mysqli_error($koneksi));
    echo "<script>
            alert('Data mapel gagal dihapus: $err');
            window.location.href = 'tabel_mapel.php';
          </script>";
    exit;
}
?>