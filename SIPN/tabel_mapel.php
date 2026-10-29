<?php 
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

$sql = "SELECT 
            mapel.id,
            mapel.kode_mapel,
            mapel.nama_mapel,
            mapel.guru_id,
            guru.nama AS nama_guru
        FROM mapel
        LEFT JOIN guru ON mapel.guru_id = guru.id
        ORDER BY mapel.id DESC";

$query = mysqli_query($koneksi, $sql);
$total_mapel = ($query) ? mysqli_num_rows($query) : 0;
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-journal-bookmark-fill text-info me-2"></i>Data Mata Pelajaran (Mapel)
                </h4>
                <p class="text-muted small mb-0">Daftar mata pelajaran aktif beserta guru pengampu</p>
            </div>
            <div>
                <a href="form4.php" class="btn btn-info btn-sm text-dark fw-medium">
                    <i class="bi bi-journal-plus me-1"></i> + Tambah Mapel
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th style="width: 15%;">Kode Mapel</th>
                            <th>Nama Mapel</th>
                            <th>Guru Pengampu</th>
                            <th class="text-center" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($query && $total_mapel > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($row['kode_mapel']) ?></span>
                                    </td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['nama_mapel']) ?></td>
                                    <td>
                                        <?php if (!empty($row['nama_guru'])): ?>
                                            <span class="text-dark"><i class="bi bi-person-check me-1 text-success"></i><?= htmlspecialchars($row['nama_guru']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>Belum ada guru</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="edit_mapel.php?id=<?= $row['id'] ?>" class="btn btn-outline-warning text-dark" title="Edit Mapel">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <a href="hapus_mapel.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger" title="Hapus Mapel" onclick="return confirm('Apakah Anda yakin ingin menghapus mapel <?= addslashes($row['nama_mapel']) ?>?')">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada data mata pelajaran. Silakan klik tombol "Tambah Mapel".
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-muted small py-2 px-4">
            Total: <strong><?= $total_mapel ?></strong> mata pelajaran terdaftar
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>