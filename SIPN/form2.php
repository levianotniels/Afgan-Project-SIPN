<?php
require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-mortarboard-fill me-2"></i>Form Tambah Data Siswa (Form 2)
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="penyimpanan.php" method="POST">
                        <h6 class="text-success fw-bold mb-3 border-bottom pb-2">
                            <i class="bi bi-person-badge me-1"></i> Data Profil Siswa
                        </h6>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="nis" class="form-label fw-semibold">NIS</label>
                                <input type="text" id="nis" name="nis" class="form-control" required placeholder="Contoh: 12200341">
                            </div>
                            <div class="col-sm-6">
                                <label for="kelas" class="form-label fw-semibold">Kelas</label>
                                <input type="text" id="kelas" name="kelas" class="form-control" required placeholder="Contoh: XI-RPL 1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Malikal Mulki" required>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>

                        <h6 class="text-success fw-bold mt-4 mb-3 border-bottom pb-2">
                            <i class="bi bi-key me-1"></i> Data Kredensial Akun
                        </h6>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username Akun</label>
                            <input type="text" id="username" name="username" class="form-control" required placeholder="Contoh: malikal">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password Akun</label>
                            <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password akun">
                        </div>

                        <!-- Input tersembunyi untuk role -->
                        <input type="hidden" name="role" value="siswa">

                        <div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-success px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Data Siswa
                            </button>
                            <a href="tabel_siswa.php" class="btn btn-secondary px-4">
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