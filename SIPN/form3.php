<?php
require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-person-plus-fill me-2"></i>Form Tambah User Dinamis (Form 3)
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Form diarahkan ke penyimpanan.php -->
                    <form action="penyimpanan.php" method="POST" id="formDinamis">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username Akun</label>
                            <input type="text" id="username" name="username" class="form-control" required placeholder="Contoh: ujang_23">
                            <div class="form-text">Digunakan untuk login ke sistem.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password Akun</label>
                            <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password akun">
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Ujang Supriatna">
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label fw-semibold">Pilih Role</label>
                            <select id="role" name="role" class="form-select" onchange="tampilkanFormTambahan()" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>

                        <!-- FORM TAMBAHAN KHUSUS SISWA -->
                        <div id="form_tambahan_siswa" class="p-3 bg-light rounded-3 border-start border-4 border-success mb-3" style="display: none;">
                            <h6 class="text-success fw-bold mb-3">
                                <i class="bi bi-mortarboard-fill me-1"></i> Data Tambahan Siswa
                            </h6>
                            <div class="mb-3">
                                <label for="nis" class="form-label fw-semibold small">NIS</label>
                                <input type="text" id="nis" name="nis" class="form-control" placeholder="Contoh: 12200341">
                            </div>
                            <div class="mb-2">
                                <label for="kelas" class="form-label fw-semibold small">Kelas</label>
                                <input type="text" id="kelas" name="kelas" class="form-control" placeholder="Contoh: XI-RPL 1">
                            </div>
                        </div>

                        <!-- FORM TAMBAHAN KHUSUS GURU -->
                        <div id="form_tambahan_guru" class="p-3 bg-light rounded-3 border-start border-4 border-warning mb-3" style="display: none;">
                            <h6 class="text-warning-emphasis fw-bold mb-3">
                                <i class="bi bi-person-workspace me-1"></i> Data Tambahan Guru
                            </h6>
                            <div class="mb-2">
                                <label for="nip" class="form-label fw-semibold small">NIP</label>
                                <input type="text" id="nip" name="nip" class="form-control" placeholder="Contoh: 198503302010011002">
                            </div>
                        </div>

                        <!-- JENIS KELAMIN (DITAMPILKAN JIKA ROLE SISWA / GURU) -->
                        <div id="form_jk" class="mb-3" style="display: none;">
                            <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" name="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Data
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

<script>
    function tampilkanFormTambahan() {
        var role = document.getElementById("role").value;
        var formSiswa = document.getElementById("form_tambahan_siswa");
        var formGuru = document.getElementById("form_tambahan_guru");
        var formJk = document.getElementById("form_jk");

        var inputNis = document.getElementById("nis");
        var inputKelas = document.getElementById("kelas");
        var inputNip = document.getElementById("nip");
        var inputJk = document.getElementById("jenis_kelamin");

        if (role === "siswa") {
            formSiswa.style.display = "block";
            formGuru.style.display = "none";
            formJk.style.display = "block";

            inputNis.required = true;
            inputKelas.required = true;
            inputJk.required = true;
            inputNip.required = false;
        } else if (role === "guru") {
            formGuru.style.display = "block";
            formSiswa.style.display = "none";
            formJk.style.display = "block";

            inputNip.required = true;
            inputJk.required = true;
            inputNis.required = false;
            inputKelas.required = false;
        } else {
            // Admin atau kosong
            formSiswa.style.display = "none";
            formGuru.style.display = "none";
            formJk.style.display = "none";

            inputNis.required = false;
            inputKelas.required = false;
            inputNip.required = false;
            inputJk.required = false;
        }
    }

    // Jalankan sekali saat load jika ada pilihan default
    document.addEventListener("DOMContentLoaded", tampilkanFormTambahan);
</script>

<?php require_once __DIR__ . '/footer.php'; ?>