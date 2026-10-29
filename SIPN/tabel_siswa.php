<?php 
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

$query = "SELECT siswa.*, users.username 
          FROM siswa 
          LEFT JOIN users ON siswa.user_id = users.id 
          ORDER BY siswa.id ASC";
$result = mysqli_query($koneksi, $query);
$total_siswa = ($result) ? mysqli_num_rows($result) : 0;
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-person-video3 text-success me-2"></i>Data Siswa
                </h4>
                <p class="text-muted small mb-0">Daftar siswa yang terdaftar dalam sistem informasi sekolah</p>
            </div>
            <div>
                <a href="form2.php" class="btn btn-success btn-sm">
                    <i class="bi bi-person-plus me-1"></i> + Tambah Siswa
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th class="text-center" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $total_siswa > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-muted"><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['nis']) ?></span></td>
                                    <td class="fw-medium"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= htmlspecialchars($row['kelas']) ?></span></td>
                                    <td>
                                        <?php if ($row['jenis_kelamin'] === 'L'): ?>
                                            <span class="text-primary fw-semibold"><i class="bi bi-gender-male me-1"></i>Laki-laki</span>
                                        <?php else: ?>
                                            <span class="text-danger fw-semibold"><i class="bi bi-gender-female me-1"></i>Perempuan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="form_edit.php?id=<?= $row['user_id'] ?>&role=siswa" class="btn btn-outline-primary" title="Edit Siswa">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <a href="aksi_delete_user.php?id=<?= $row['user_id'] ?>" class="btn btn-outline-danger" title="Hapus Siswa" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa <?= addslashes($row['nama']) ?>?')">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada data siswa. Silakan klik tombol "Tambah Siswa".
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white text-muted small py-2 px-4">
            Total: <strong><?= $total_siswa ?></strong> siswa terdaftar
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>