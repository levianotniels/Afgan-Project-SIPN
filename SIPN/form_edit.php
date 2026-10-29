<?php
require_once __DIR__ . '/koneksi.php';

if (!isset($_GET['id']) || !isset($_GET['role'])) {
    echo "<script>
            alert('Parameter user tidak lengkap!');
            window.location.href='tabel_users.php';
          </script>";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$role = mysqli_real_escape_string($koneksi, $_GET['role']);

require_once __DIR__ . '/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

<?php if ($role === 'admin'): ?>
    <?php
    $sql = "SELECT id AS user_id, username, role FROM users WHERE id = '$id' AND role = 'admin'";
    $query = mysqli_query($koneksi, $sql);
    $admin = $query ? mysqli_fetch_assoc($query) : null;

    if (!$admin) {
        echo "<script>alert('Data admin tidak ditemukan'); window.location.href='tabel_users.php';</script>";
        exit;
    }
    ?>
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-danger text-white py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="bi bi-shield-lock-fill me-2"></i>Form Edit User (Admin)
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="aksi_edit.php?aksi=editadmin" method="POST">
                <input type="hidden" name="id_user" value="<?= htmlspecialchars($admin['user_id']) ?>">
                <input type="hidden" name="role" value="admin">

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($admin['username']) ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password Akun</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika password tidak ingin diubah">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengganti password lama.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="edit" class="btn btn-danger px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="tabel_users.php" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($role === 'siswa'): ?>
    <?php
    $sql = "SELECT users.id AS user_id, users.username, users.role, siswa.id AS siswa_id, siswa.nis, siswa.nama, siswa.kelas, siswa.jenis_kelamin 
            FROM users 
            LEFT JOIN siswa ON users.id = siswa.user_id 
            WHERE users.id = '$id' AND users.role = 'siswa'";
    $query = mysqli_query($koneksi, $sql);
    $siswa = $query ? mysqli_fetch_assoc($query) : null;

    if (!$siswa) {
        echo "<script>alert('Data siswa tidak ditemukan'); window.location.href='tabel_users.php';</script>";
        exit;
    }
    ?>
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-success text-white py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="bi bi-mortarboard-fill me-2"></i>Form Edit User (Siswa)
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="aksi_edit.php?aksi=editsiswa" method="POST">
                <input type="hidden" name="id_user" value="<?= htmlspecialchars($siswa['user_id']) ?>">
                <input type="hidden" name="id_siswa" value="<?= htmlspecialchars($siswa['siswa_id'] ?? '') ?>">
                <input type="hidden" name="role" value="siswa">

                <h6 class="text-success fw-bold mb-3 border-bottom pb-2">
                    <i class="bi bi-person-badge me-1"></i> Data Profil Siswa
                </h6>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="nis" class="form-label fw-semibold">NIS</label>
                        <input type="text" name="nis" id="nis" class="form-control" value="<?= htmlspecialchars($siswa['nis'] ?? '') ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <label for="kelas" class="form-label fw-semibold">Kelas</label>
                        <input type="text" name="kelas" id="kelas" class="form-control" value="<?= htmlspecialchars($siswa['kelas'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap Siswa</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="L" <?= (($siswa['jenis_kelamin'] ?? '') === 'L') ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="jkL">Laki-laki (L)</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="P" <?= (($siswa['jenis_kelamin'] ?? '') === 'P') ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="jkP">Perempuan (P)</label>
                    </div>
                </div>

                <h6 class="text-success fw-bold mt-4 mb-3 border-bottom pb-2">
                    <i class="bi bi-key me-1"></i> Data Kredensial Akun
                </h6>

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($siswa['username']) ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password Akun</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah password.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="edit" class="btn btn-success px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="tabel_users.php" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($role === 'guru'): ?>
    <?php
    $sql = "SELECT users.id AS user_id, users.username, users.role, guru.id AS guru_id, guru.nip, guru.nama, guru.jenis_kelamin 
            FROM users 
            LEFT JOIN guru ON users.id = guru.user_id 
            WHERE users.id = '$id' AND users.role = 'guru'";
    $query = mysqli_query($koneksi, $sql);
    $guru = $query ? mysqli_fetch_assoc($query) : null;

    if (!$guru) {
        echo "<script>alert('Data guru tidak ditemukan'); window.location.href='tabel_users.php';</script>";
        exit;
    }
    ?>
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="bi bi-person-workspace me-2"></i>Form Edit User (Guru)
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="aksi_edit.php?aksi=editguru" method="POST">
                <input type="hidden" name="id_user" value="<?= htmlspecialchars($guru['user_id']) ?>">
                <input type="hidden" name="id_guru" value="<?= htmlspecialchars($guru['guru_id'] ?? '') ?>">
                <input type="hidden" name="role" value="guru">

                <h6 class="text-primary fw-bold mb-3 border-bottom pb-2">
                    <i class="bi bi-person-badge me-1"></i> Data Profil Guru
                </h6>

                <div class="mb-3">
                    <label for="nip" class="form-label fw-semibold">NIP</label>
                    <input type="text" name="nip" id="nip" class="form-control" value="<?= htmlspecialchars($guru['nip'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap Guru</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="<?= htmlspecialchars($guru['nama'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkGuruL" value="L" <?= (($guru['jenis_kelamin'] ?? '') === 'L') ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="jkGuruL">Laki-laki (L)</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkGuruP" value="P" <?= (($guru['jenis_kelamin'] ?? '') === 'P') ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="jkGuruP">Perempuan (P)</label>
                    </div>
                </div>

                <h6 class="text-primary fw-bold mt-4 mb-3 border-bottom pb-2">
                    <i class="bi bi-key me-1"></i> Data Kredensial Akun
                </h6>

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($guru['username']) ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password Akun</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah password.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="edit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="tabel_users.php" class="btn btn-secondary px-4">Kembali</a>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <div class="alert alert-danger">Role user tidak valid.</div>
    <a href="tabel_users.php" class="btn btn-secondary">Kembali</a>
<?php endif; ?>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>