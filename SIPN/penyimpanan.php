<?php
// Aktifkan laporan error PHP untuk debugging yang aman
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Matikan exception otomatis MySQLi agar bisa dikelola manual
mysqli_report(MYSQLI_REPORT_OFF);

require_once __DIR__ . '/koneksi.php';

// Pastikan request datang dari Method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['submit'])) {

    // Ambil data dasar
    $uss           = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? ''));
    $nama          = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? $_POST['username'] ?? ''));
    $role          = mysqli_real_escape_string($koneksi, trim($_POST['role'] ?? ''));
    $jenis_kelamin = mysqli_real_escape_string($koneksi, trim($_POST['jenis_kelamin'] ?? ''));
    $pw_raw        = trim($_POST['password'] ?? '');

    // 1. Validasi dasar field utama
    if (empty($uss) || empty($pw_raw) || empty($role)) {
        echo "<script>alert('Username, Password, dan Role wajib diisi!'); window.history.back();</script>";
        exit;
    }

    if (!in_array($role, ['admin', 'guru', 'siswa'])) {
        echo "<script>alert('Role tidak valid!'); window.history.back();</script>";
        exit;
    }

    // 2. Cek duplikasi username
    $cek_username = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$uss'");
    if ($cek_username && mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah terpakai, silakan gunakan username lain!'); window.history.back();</script>";
        exit;
    }

    // 3. Validasi khusus role siswa
    $nis   = '';
    $kelas = '';
    if ($role === 'siswa') {
        $nis   = mysqli_real_escape_string($koneksi, trim($_POST['nis'] ?? ''));
        $kelas = mysqli_real_escape_string($koneksi, trim($_POST['kelas'] ?? ''));

        if (empty($nis) || empty($kelas)) {
            echo "<script>alert('NIS dan Kelas wajib diisi untuk role Siswa!'); window.history.back();</script>";
            exit;
        }

        // Cek duplikasi NIS
        $cek_nis = mysqli_query($koneksi, "SELECT id FROM siswa WHERE nis = '$nis'");
        if ($cek_nis && mysqli_num_rows($cek_nis) > 0) {
            echo "<script>alert('NIS sudah terdaftar dalam sistem!'); window.history.back();</script>";
            exit;
        }

        if (empty($jenis_kelamin)) {
            $jenis_kelamin = 'L'; // default
        }
    }

    // 4. Validasi khusus role guru
    $nip = '';
    if ($role === 'guru') {
        $nip = mysqli_real_escape_string($koneksi, trim($_POST['nip'] ?? ''));

        if (empty($nip)) {
            echo "<script>alert('NIP wajib diisi untuk role Guru!'); window.history.back();</script>";
            exit;
        }

        // Cek duplikasi NIP
        $cek_nip = mysqli_query($koneksi, "SELECT id FROM guru WHERE nip = '$nip'");
        if ($cek_nip && mysqli_num_rows($cek_nip) > 0) {
            echo "<script>alert('NIP sudah terdaftar dalam sistem!'); window.history.back();</script>";
            exit;
        }

        if (empty($jenis_kelamin)) {
            $jenis_kelamin = 'L'; // default
        }
    }

    // Hash password demi keamanan
    $pw_hash = password_hash($pw_raw, PASSWORD_DEFAULT);

    // 5. Simpan ke tabel users
    $sql_usr = "INSERT INTO users (username, password, role, created_at) VALUES ('$uss', '$pw_hash', '$role', NOW())";
    $query_usr = mysqli_query($koneksi, $sql_usr);

    if ($query_usr) {
        $id_terakhir = mysqli_insert_id($koneksi);

        // 6. Simpan ke tabel relasi spesifik berdasarkan Role
        if ($role === 'siswa') {
            $sql_siswa = "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, user_id) 
                          VALUES ('$nis', '$nama', '$kelas', '$jenis_kelamin', $id_terakhir)";
            
            if (!mysqli_query($koneksi, $sql_siswa)) {
                // Rollback user jika gagal simpan ke siswa
                mysqli_query($koneksi, "DELETE FROM users WHERE id = $id_terakhir");
                $err = addslashes(mysqli_error($koneksi));
                echo "<script>alert('Gagal simpan ke tabel siswa: $err'); window.history.back();</script>";
                exit;
            }

        } elseif ($role === 'guru') {
            $sql_guru = "INSERT INTO guru (nip, nama, jenis_kelamin, user_id) 
                         VALUES ('$nip', '$nama', '$jenis_kelamin', $id_terakhir)";
            
            if (!mysqli_query($koneksi, $sql_guru)) {
                // Rollback user jika gagal simpan ke guru
                mysqli_query($koneksi, "DELETE FROM users WHERE id = $id_terakhir");
                $err = addslashes(mysqli_error($koneksi));
                echo "<script>alert('Gagal simpan ke tabel guru: $err'); window.history.back();</script>";
                exit;
            }
        }

        // Jika berhasil semua (Termasuk Admin)
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='tabel_users.php';</script>";
        exit;

    } else {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>alert('Gagal simpan ke tabel users: $err'); window.history.back();</script>";
        exit;
    }
} else {
    // Akses langsung tanpa POST
    header("Location: form3.php");
    exit;
}
?>