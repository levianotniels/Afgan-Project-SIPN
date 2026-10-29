<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user']) || isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $nama     = trim($_POST['nama'] ?? '');
    $nis      = trim($_POST['nis'] ?? '');
    $kelas    = trim($_POST['kelas'] ?? '');
    $jk       = trim($_POST['jenis_kelamin'] ?? '');

    if (empty($username) || empty($password) || empty($nama) || empty($nis) || empty($kelas) || empty($jk)) {
        $error = "Semua field formulir wajib diisi!";
    } else {
        $username_safe = mysqli_real_escape_string($koneksi, $username);
        $nis_safe      = mysqli_real_escape_string($koneksi, $nis);
        $nama_safe     = mysqli_real_escape_string($koneksi, $nama);
        $kelas_safe    = mysqli_real_escape_string($koneksi, $kelas);
        $jk_safe       = mysqli_real_escape_string($koneksi, $jk);

        // Cek duplikasi username
        $cek_user = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username_safe'");
        if ($cek_user && mysqli_num_rows($cek_user) > 0) {
            $error = "Username sudah digunakan, silakan pilih username lain.";
        } else {
            // Cek duplikasi NIS
            $cek_nis = mysqli_query($koneksi, "SELECT id FROM siswa WHERE nis = '$nis_safe'");
            if ($cek_nis && mysqli_num_rows($cek_nis) > 0) {
                $error = "NIS sudah terdaftar dalam sistem!";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins_user = mysqli_query($koneksi, "INSERT INTO users (username, password, role, created_at) VALUES ('$username_safe', '$hash', 'siswa', NOW())");

                if ($ins_user) {
                    $user_id = mysqli_insert_id($koneksi);
                    $ins_siswa = mysqli_query($koneksi, "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, user_id) VALUES ('$nis_safe', '$nama_safe', '$kelas_safe', '$jk_safe', $user_id)");

                    if ($ins_siswa) {
                        header("Location: login.php?pesan=registered");
                        exit;
                    } else {
                        // Rollback insert user jika insert siswa gagal
                        mysqli_query($koneksi, "DELETE FROM users WHERE id = $user_id");
                        $error = "Gagal mendaftarkan data siswa: " . mysqli_error($koneksi);
                    }
                } else {
                    $error = "Gagal membuat akun user: " . mysqli_error($koneksi);
                }
            }
        }
    }
}

require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-2">
                            <i class="bi bi-mortarboard-fill fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Registrasi Akun Siswa</h4>
                        <p class="text-muted small">Daftarkan diri Anda untuk mengakses sistem SIPN</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="register.php">
                        <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                            <i class="bi bi-person-badge me-1"></i> Data Profil Siswa
                        </h6>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="nis" class="form-label small fw-semibold">NIS</label>
                                <input type="text" id="nis" name="nis" class="form-control" placeholder="Contoh: 122001" required value="<?= htmlspecialchars($_POST['nis'] ?? '') ?>">
                            </div>
                            <div class="col-sm-6">
                                <label for="kelas" class="form-label small fw-semibold">Kelas</label>
                                <input type="text" id="kelas" name="kelas" class="form-control" placeholder="Contoh: XI-RPL 1" required value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap siswa" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label small fw-semibold">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                <option value="" Pilih Jenis Kelamin /option>
                                <option value="L" <?= (($_POST['jenis_kelamin'] ?? '') === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                                <option value="P" <?= (($_POST['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                            </select>
                        </div>

                        <h6 class="text-primary fw-bold mt-4 mb-3 border-bottom pb-2">
                            <i class="bi bi-key me-1"></i> Kredensial Akun
                        </h6>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" id="username" name="username" class="form-control" placeholder="Pilih username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                            </div>
                            <div class="col-sm-6">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            <i class="bi bi-person-check me-1"></i> Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-2 border-top">
                        <p class="text-muted small mb-0">
                            Sudah memiliki akun? <a href="login.php" class="text-decoration-none fw-semibold">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
