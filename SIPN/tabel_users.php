<?php 
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

// Query ke tabel users
$sql = "SELECT * FROM users ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);

$data = []; 
if ($query && mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
}
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-people-fill text-primary me-2"></i>Data Users
                </h4>
                <p class="text-muted small mb-0">Kelola akun administrator, guru, dan siswa di sistem SIPN</p>
            </div>
            <div class="d-flex gap-2">
                <a href="form1.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-shield-plus me-1"></i> + Admin
                </a>
                <a href="form2.php" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-person-plus me-1"></i> + Siswa
                </a>
                <a href="form3.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> + Tambah User
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th scope="col" class="ps-4" style="width: 5%;">No</th>
                            <th scope="col">Username</th> 
                            <th scope="col">Role</th>
                            <th scope="col">Waktu Dibuat</th>
                            <th scope="col" class="text-center" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data)): ?>
                            <?php $no = 1; foreach ($data as $user): ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-muted"><?= $no++ ?></td>
                                    <td class="fw-medium">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-person-circle text-secondary"></i>
                                            <span><?= htmlspecialchars($user['username']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($user['role'] === 'admin'): ?>
                                            <span class="badge bg-danger text-uppercase px-2 py-1">Admin</span>
                                        <?php elseif ($user['role'] === 'guru'): ?>
                                            <span class="badge bg-primary text-uppercase px-2 py-1">Guru</span>
                                        <?php else: ?>
                                            <span class="badge bg-success text-uppercase px-2 py-1">Siswa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($user['created_at'] ?? '-') ?></td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="form_edit.php?id=<?= $user['id'] ?>&role=<?= $user['role'] ?>" class="btn btn-outline-primary" title="Edit User">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <a href="aksi_delete_user.php?id=<?= $user['id'] ?>" class="btn btn-outline-danger" title="Hapus User" onclick="return confirm('Apakah Anda yakin ingin menghapus user <?= addslashes($user['username']) ?>?')">
                                                <i class="bi bi-trash me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i> Belum ada data user tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-muted small py-2 px-4">
            Total: <strong><?= count($data) ?></strong> akun terdaftar
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>