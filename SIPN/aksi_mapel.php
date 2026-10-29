<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['kirim'])) {

    $kode_mapel = mysqli_real_escape_string($koneksi, trim($_POST['kode_mapel'] ?? ''));
    $nama_mapel = mysqli_real_escape_string($koneksi, trim($_POST['nama_mapel'] ?? ''));
    $guru_id    = !empty($_POST['guru_id']) ? (int)$_POST['guru_id'] : 'NULL';

    if (empty($kode_mapel) || empty($nama_mapel)) {
        echo "<script>alert('Kode Mapel dan Nama Mapel wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Cek duplikasi kode_mapel
    $cek_kode = mysqli_query($koneksi, "SELECT id FROM mapel WHERE kode_mapel = '$kode_mapel'");
    if ($cek_kode && mysqli_num_rows($cek_kode) > 0) {
        echo "<script>alert('Kode Mapel sudah terdaftar! Gunakan kode lain.'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO mapel (kode_mapel, nama_mapel, guru_id) VALUES ('$kode_mapel', '$nama_mapel', $guru_id)";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "<script>alert('Mata pelajaran berhasil ditambahkan!'); window.location.href='tabel_mapel.php';</script>";
        exit;
    } else {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>alert('Gagal menambahkan mapel: $err'); window.history.back();</script>";
        exit;
    }
} else {
    header("Location: tabel_mapel.php");
    exit;
}
?>