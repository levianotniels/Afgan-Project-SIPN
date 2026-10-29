<?php
require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-shield-lock-fill me-2"></i>Form Tambah User Admin (Form 1)
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="penyimpanan.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username Akun</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Contoh: admin_utama" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Administrator Sekolah">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password Akun</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        </div>

                        <!-- Role admin tersembunyi -->
                        <input type="hidden" name="role" value="admin">

                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-danger px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Data Admin
                            </button>
                            <a href="tabel_users.php" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>