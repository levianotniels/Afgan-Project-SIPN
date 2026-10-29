<?php 
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

// Mengambil data guru untuk pilihan select
$sql_guru = "SELECT id, nama FROM guru ORDER BY nama ASC";
$query_guru = mysqli_query($koneksi, $sql_guru);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-info text-dark py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-journal-plus me-2"></i>Form Tambah Mata Pelajaran (Form 4)
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="aksi_mapel.php" method="POST">

                        <!-- KODE MAPEL -->
                        <div class="mb-3">
                            <label for="kode_mapel" class="form-label fw-semibold">Kode Mapel</label>
                            <input
                                type="text"
                                class="form-control"
                                id="kode_mapel"
                                name="kode_mapel"
                                placeholder="Contoh: MTK01 / PPLG01"
                                required
                            >
                        </div>

                        <!-- NAMA MAPEL -->
                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label fw-semibold">Nama Mata Pelajaran</label>
                            <input
                                type="text"
                                class="form-control"
                                id="nama_mapel"
                                name="nama_mapel"
                                placeholder="Contoh: Matematika Diskrit"
                                required
                            >
                        </div>

                        <!-- GURU PENGAMPU -->
                        <div class="mb-4">
                            <label for="guru_id" class="form-label fw-semibold">Guru Pengampu</label>
                            <select
                                class="form-select"
                                id="guru_id"
                                name="guru_id"
                                required
                            >
                                <option value="">-- Pilih Guru --</option>
                                <?php if ($query_guru && mysqli_num_rows($query_guru) > 0): ?>
                                    <?php while ($guru = mysqli_fetch_assoc($query_guru)): ?>
                                        <option value="<?= $guru['id'] ?>">
                                            <?= htmlspecialchars($guru['nama']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                            <div class="form-text">Pilih guru yang mengajar mata pelajaran ini.</div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex gap-2">
                            <button
                                type="submit"
                                name="kirim"
                                class="btn btn-info px-4 fw-semibold text-dark"
                            >
                                <i class="bi bi-save me-1"></i> Simpan Mapel
                            </button>
                            <a
                                href="tabel_mapel.php"
                                class="btn btn-secondary px-4"
                            >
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