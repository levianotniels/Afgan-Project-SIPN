<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user']) || isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = $_GET['error'] ?? '';
$pesan = $_GET['pesan'] ?? '';

require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-2">
                            <i class="bi bi-shield-lock-fill fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Login SIPN</h4>
                        <p class="text-muted small">Silakan masuk menggunakan akun Anda</p>
                    </div>

                    <?php if ($error === 'gagal'): ?>
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Username atau password salah!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error === 'kosong'): ?>
                        <div class="alert alert-warning alert-dismissible fade show small" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> Username dan password wajib diisi!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($pesan === 'registered'): ?>
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            <i class="bi bi-check-circle-fill me-1"></i> Registrasi berhasil! Silakan login.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="aksi_login.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input 
                                    type="text" 
                                    id="username"
                                    name="username" 
                                    class="form-control"
                                    placeholder="Masukkan username"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                                <input 
                                    type="password" 
                                    id="password"
                                    name="password" 
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    required
                                >
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-2 border-top">
                        <p class="text-muted small mb-0">
                            Belum punya akun? <a href="register.php" class="text-decoration-none fw-semibold">Daftar Akun Siswa</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>