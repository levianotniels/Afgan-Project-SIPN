<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/koneksi.php';

// Pastikan ada parameter id yang dikirim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
            alert('ID user tidak ditemukan!');
            window.location.href='tabel_users.php';
          </script>";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data user untuk mengetahui role-nya
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$id'");

if ($cek && mysqli_num_rows($cek) > 0) {
    $user = mysqli_fetch_assoc($cek);
    $role = $user['role'];

    // Hapus data berjenjang untuk mencegah foreign key constraint error
    if ($role === 'siswa') {
        $q_s = mysqli_query($koneksi, "SELECT id FROM siswa WHERE user_id = '$id'");
        if ($q_s && mysqli_num_rows($q_s) > 0) {
            $r_s = mysqli_fetch_assoc($q_s);
            $siswa_id = (int)$r_s['id'];
            mysqli_query($koneksi, "DELETE FROM nilai_rapor WHERE siswa_id = $siswa_id");
            mysqli_query($koneksi, "DELETE FROM mengajar WHERE siswa_id = '$siswa_id'");
        }
        mysqli_query($koneksi, "DELETE FROM siswa WHERE user_id = '$id'");

    } elseif ($role === 'guru') {
        $q_g = mysqli_query($koneksi, "SELECT id FROM guru WHERE user_id = '$id'");
        if ($q_g && mysqli_num_rows($q_g) > 0) {
            $r_g = mysqli_fetch_assoc($q_g);
            $guru_id = (int)$r_g['id'];
            // Lepas keterikatan guru pada mapel
            mysqli_query($koneksi, "UPDATE mapel SET guru_id = NULL WHERE guru_id = $guru_id");
        }
        mysqli_query($koneksi, "DELETE FROM guru WHERE user_id = '$id'");
    }

    // Terakhir hapus dari tabel users
    $hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id = '$id'");

    if ($hapus) {
        echo "<script>
                alert('User berhasil dihapus!');
                window.location.href='tabel_users.php';
              </script>";
    } else {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>
                alert('Gagal menghapus user: $err');
                window.location.href='tabel_users.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Data user tidak ditemukan di database!');
            window.location.href='tabel_users.php';
          </script>";
}
?>