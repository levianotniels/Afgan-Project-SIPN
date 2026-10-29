<?php
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: tabel_mapel.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil data mapel berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM mapel WHERE id = $id");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>alert('Data mapel tidak ditemukan.'); window.location.href='tabel_mapel.php';</script>";
    exit;
}

$mapel = mysqli_fetch_assoc($query);

// Ambil data guru untuk pilihan dropdown
$query_guru = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY nama ASC");

// Jika tombol Update ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['update'])) {
    $kode_mapel = mysqli_real_escape_string($koneksi, trim($_POST['kode_mapel'] ?? ''));
    $nama_mapel = mysqli_real_escape_string($koneksi, trim($_POST['nama_mapel'] ?? ''));
    $guru_id    = !empty($_POST['guru_id']) ? (int) $_POST['guru_id'] : 'NULL';

    if (empty($kode_mapel) || empty($nama_mapel)) {
        echo "<script>alert('Kode Mapel dan Nama Mapel wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // Cek duplikasi kode_mapel pada mapel lain
    $cek_kode = mysqli_query($koneksi, "SELECT id FROM mapel WHERE kode_mapel = '$kode_mapel' AND id != $id");
    if ($cek_kode && mysqli_num_rows($cek_kode) > 0) {
        echo "<script>alert('Kode Mapel sudah digunakan oleh mata pelajaran lain!'); window.history.back();</script>";
        exit;
    }

    $update = mysqli_query(
        $koneksi,
        "UPDATE mapel SET
            kode_mapel = '$kode_mapel',
            nama_mapel = '$nama_mapel',
            guru_id = $guru_id
        WHERE id = $id"
    );

    if ($update) {
        echo "<script>
                alert('Data mapel berhasil diperbarui!');
                window.location.href = 'tabel_mapel.php';
              </script>";
        exit;
    } else {
        $err = addslashes(mysqli_error($koneksi));
        echo "<script>alert('Data mapel gagal diperbarui: $err');</script>";
    }
}

require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Mata Pelajaran
                    </h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST">

                        <!-- Kode Mapel -->
                        <div class="mb-3">
                            <label for="kode_mapel" class="form-label fw-semibold">Kode Mapel</label>
                            <input
                                type="text"
                                name="kode_mapel"
                                id="kode_mapel"
                                class="form-control"
                                value="<?= htmlspecialchars($mapel['kode_mapel']); ?>"
                                required
                            >
                        </div>

                        <!-- Nama Mapel -->
                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label fw-semibold">Nama Mapel</label>
                            <input
                                type="text"
                                name="nama_mapel"
                                id="nama_mapel"
                                class="form-control"
                                value="<?= htmlspecialchars($mapel['nama_mapel']); ?>"
                                required
                            >
                        </div>

                        <!-- Pilihan Guru -->
                        <div class="mb-4">
                            <label for="guru_id" class="form-label fw-semibold">Guru Pengampu</label>
                            <select
                                name="guru_id"
                                id="guru_id"
                                class="form-select"
                                required
                            >
                                <option value="">-- Pilih Guru --</option>
                                <?php if ($query_guru && mysqli_num_rows($query_guru) > 0): ?>
                                    <?php while ($guru = mysqli_fetch_assoc($query_guru)): ?>
                                        <option
                                            value="<?= $guru['id']; ?>"
                                            <?= ($mapel['guru_id'] == $guru['id']) ? 'selected' : ''; ?>
                                        >
                                            <?= htmlspecialchars($guru['nama']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-2">
                            <button
                                type="submit"
                                name="update"
                                class="btn btn-warning px-4 fw-semibold text-dark"
                            >
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                            <a
                                href="tabel_mapel.php"
                                class="btn btn-secondary px-4"
                            >
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>