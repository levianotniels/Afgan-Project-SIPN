<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';

$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-people-fill text-primary me-2"></i>Daftar Users (Ringkas)
            </h5>
            <a href="tabel_users.php" class="btn btn-outline-primary btn-sm">Buka Tabel Users Lengkap</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Created at</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($query && mysqli_num_rows($query) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-muted">#<?= $row['id']; ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['username']); ?></td>
                                <td>
                                    <?php if ($row['role'] === 'admin'): ?>
                                        <span class="badge bg-danger text-uppercase">Admin</span>
                                    <?php elseif ($row['role'] === 'guru'): ?>
                                        <span class="badge bg-primary text-uppercase">Guru</span>
                                    <?php else: ?>
                                        <span class="badge bg-success text-uppercase">Siswa</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($row['created_at'] ?? '-'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada user.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>