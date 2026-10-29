<?php 
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

$query = "SELECT guru.*, users.username 
          FROM guru 
          LEFT JOIN users ON guru.user_id = users.id 
          ORDER BY guru.id ASC";
$result = mysqli_query($koneksi, $query);
$total_guru = ($result) ? mysqli_num_rows($result) : 0;
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-person-workspace text-warning me-2"></i>Data Guru
                </h4>
                <p class="text-muted small mb-0">Daftar tenaga pengajar yang terdaftar dalam sistem informasi sekolah</p>
            </div>
            <div>
                <a href="form3.php" class="btn btn-warning btn-sm text-dark fw-medium">
                    <i class="bi bi-person-plus me-1"></i> + Tambah Guru
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Jenis Kelamin</th>
                            <th class="text-center" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $total_guru > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-muted"><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['nip']) ?></span></td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td>
                                        <?php if ($row['jenis_kelamin'] === 'L'): ?>
                                            <span class="text-primary fw-semibold"><i class="bi bi-gender-male me-1"></i>Laki-laki</span>
                                        <?php else: ?>
                                            <span class="text-danger fw-semibold"><i class="bi bi-gender-female me-1"></i>Perempuan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="form_edit.php?id=<?= $row['user_id'] ?>&role=guru" class="btn btn-outline-primary" title="Edit Guru">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <a href="aksi_delete_user.php?id=<?= $row['user_id'] ?>" class="btn btn-outline-danger" title="Hapus Guru" onclick="return confirm('Apakah Anda yakin ingin menghapus guru <?= addslashes($row['nama']) ?>?')">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada data guru. Silakan klik tombol "Tambah Guru".
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-muted small py-2 px-4">
            Total: <strong><?= $total_guru ?></strong> guru terdaftar
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
