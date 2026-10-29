<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/koneksi.php';

$id       = mysqli_real_escape_string($koneksi, trim($_POST['id_user'] ?? $_POST['id'] ?? ''));
$username = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
$role     = mysqli_real_escape_string($koneksi, trim($_POST['role'] ?? ''));
$pass     = trim($_POST['password'] ?? $_POST['pass'] ?? '');
$aksi     = $_GET['aksi'] ?? '';

if (empty($id) || empty($username)) {
    echo "<script>alert('Data user tidak lengkap untuk diproses!'); window.history.back();</script>";
    exit;
}

// 1. Cek duplikasi username untuk user lain
$cek_user = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username' AND id != '$id'");
if ($cek_user && mysqli_num_rows($cek_user) > 0) {
    echo "<script>alert('Username sudah digunakan oleh user lain! Silakan gunakan username berbeda.'); window.history.back();</script>";
    exit;
}

// 2. Update tabel users
if (!empty($pass)) {
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
    $sql_users = "UPDATE users SET username = '$username', password = '$pass_hash' WHERE id = '$id'";
} else {
    $sql_users = "UPDATE users SET username = '$username' WHERE id = '$id'";
}

$hasil_users = mysqli_query($koneksi, $sql_users);
if (!$hasil_users) {
    $err = addslashes(mysqli_error($koneksi));
    echo "<script>alert('Gagal update tabel users: $err'); window.history.back();</script>";
    exit;
}

// 3. Update tabel turunan berdasarkan aksi / role
$hasil_relasi = true;

if ($aksi === 'editsiswa' || $aksi === 'edituser' || $role === 'siswa') {
    $nis   = mysqli_real_escape_string($koneksi, trim($_POST['nis'] ?? ''));
    $nama  = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
    $kelas = mysqli_real_escape_string($koneksi, trim($_POST['kelas'] ?? ''));
    $jk    = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin'] ?? ''));

    // Cek apakah data siswa sudah ada di database untuk user_id ini
    $cek_siswa = mysqli_query($koneksi, "SELECT id FROM siswa WHERE user_id = '$id'");
    if ($cek_siswa && mysqli_num_rows($cek_siswa) > 0) {
        $sql_siswa = "UPDATE siswa SET
                        nis = '$nis',
                        nama = '$nama',
                        kelas = '$kelas',
                        jenis_kelamin = '$jk'
                      WHERE user_id = '$id'";
    } else {
        // Jika belum ada record siswa, buat baru
        $sql_siswa = "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, user_id) 
                      VALUES ('$nis', '$nama', '$kelas', '$jk', '$id')";
    }

    $hasil_relasi = mysqli_query($koneksi, $sql_siswa);
    if (!$hasil_relasi) {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>alert('Gagal update data siswa: $err'); window.history.back();</script>";
        exit;
    }

} elseif ($aksi === 'editguru' || $role === 'guru') {
    $nip  = mysqli_real_escape_string($koneksi, trim($_POST['nip'] ?? ''));
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
    $jk   = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin'] ?? ''));

    // Cek apakah data guru sudah ada di database untuk user_id ini
    $cek_guru = mysqli_query($koneksi, "SELECT id FROM guru WHERE user_id = '$id'");
    if ($cek_guru && mysqli_num_rows($cek_guru) > 0) {
        $sql_guru = "UPDATE guru SET
                        nip = '$nip',
                        nama = '$nama',
                        jenis_kelamin = '$jk'
                     WHERE user_id = '$id'";
    } else {
        // Jika belum ada record guru, buat baru
        $sql_guru = "INSERT INTO guru (nip, nama, jenis_kelamin, user_id) 
                     VALUES ('$nip', '$nama', '$jk', '$id')";
    }

    $hasil_relasi = mysqli_query($koneksi, $sql_guru);
    if (!$hasil_relasi) {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>alert('Gagal update data guru: $err'); window.history.back();</script>";
        exit;
    }
}

// 4. Hasil akhir
if ($hasil_users && $hasil_relasi) {
    echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href='tabel_users.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal diperbarui!');
            window.location.href='tabel_users.php';
          </script>";
}
?>