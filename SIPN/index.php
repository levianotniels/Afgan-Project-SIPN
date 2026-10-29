<?php
// Mulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hubungkan ke database dan navbar
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/navbar.php';
 
// Ambil info session jika ada user yang login
$user_login = $_SESSION['user']['username'] ?? ($_SESSION['username'] ?? null);
$role_login = $_SESSION['user']['role'] ?? ($_SESSION['role'] ?? null);

// Inisialisasi data statistik
$total_users = 0;
$total_siswa = 0;
$total_guru  = 0;
$total_mapel = 0;

$admin_count = 0;
$guru_user_count = 0;
$siswa_user_count = 0;

$res_recent_users = null;

if ($koneksi) {
    // 1. Hitung total users & role
    $res_users = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
    if ($res_users) {
        $row = mysqli_fetch_assoc($res_users);
        $total_users = (int)($row['total'] ?? 0);
    }

    $res_role = @mysqli_query($koneksi, "SELECT role, COUNT(*) as jml FROM users GROUP BY role");
    if ($res_role) {
        while ($r = mysqli_fetch_assoc($res_role)) {
            if ($r['role'] === 'admin') $admin_count = (int)$r['jml'];
            if ($r['role'] === 'guru') $guru_user_count = (int)$r['jml'];
            if ($r['role'] === 'siswa') $siswa_user_count = (int)$r['jml'];
        }
    }

    // 2. Hitung total siswa
    $res_siswa = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa");
    if ($res_siswa) {
        $row = mysqli_fetch_assoc($res_siswa);
        $total_siswa = (int)($row['total'] ?? 0);
    }

    // 3. Hitung total guru
    $res_guru = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM guru");
    if ($res_guru) {
        $row = mysqli_fetch_assoc($res_guru);
        $total_guru = (int)($row['total'] ?? 0);
    }

    // 4. Hitung total mata pelajaran
    $res_mapel = @mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mapel");
    if ($res_mapel) {
        $row = mysqli_fetch_assoc($res_mapel);
        $total_mapel = (int)($row['total'] ?? 0);
    }

    // 5. Ambil 5 user terbaru
    $res_recent_users = @mysqli_query($koneksi, "SELECT id, username, role, created_at FROM users ORDER BY id DESC LIMIT 5");
}
?>

<style>
  .hero-banner {
    background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 50%, #084298 100%);
    color: white;
    border-radius: 12px;
    padding: 2.2rem 2rem;
    box-shadow: 0 10px 25px rgba(13, 110, 253, 0.15);
  }
  .stat-card {
    border: none;
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
  }
  .stat-icon {
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 1.4rem;
  }
  .menu-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.2s ease;
    text-decoration: none;
    color: inherit;
    display: block;
    background: #ffffff;
  }
  .menu-card:hover {
    border-color: #0d6efd;
    box-shadow: 0 6px 18px rgba(13, 110, 253, 0.12);
    color: inherit;
  }
</style>

<div class="container my-4">

  <!-- Welcome / Hero Section -->
  <div class="hero-banner mb-4">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h1 class="display-6 fw-bold mb-2">
          <i class="bi bi-mortarboard-fill me-2"></i>SIPN
        </h1>
        <p class="lead fs-6 mb-2">
          
        </p>
        <p class="mb-0 text-white-50 small">
          Selamat datang di portal utama SIPN. Akses manajemen data user, siswa, guru, dan mata pelajaran secara terpusat.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <?php if ($user_login): ?>
          <div class="bg-white bg-opacity-25 rounded-3 p-3 d-inline-block text-start">
            <div class="small text-white-50">Sedang Login:</div>
            <div class="fw-bold text-white fs-5"><?= htmlspecialchars($user_login) ?></div>
            <span class="badge bg-light text-dark mt-1 text-uppercase"><?= htmlspecialchars($role_login ?? 'User') ?></span>
          </div>
        <?php else: ?>
          <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
            <a href="login.php" class="btn btn-light fw-medium shadow-sm">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login Akun
            </a>
            <a href="register.php" class="btn btn-outline-light fw-medium">
              <i class="bi bi-person-plus me-1"></i> Daftar Siswa
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Role Notification Alert if logged in -->
  <?php if (!empty($role_login)): ?>
    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-info-circle-fill me-2"></i>
      <?php if ($role_login === 'admin'): ?>
        Anda masuk sebagai <strong>Administrator</strong>. Anda memiliki hak penuh untuk mengelola user, siswa, guru, dan mata pelajaran.
      <?php elseif ($role_login === 'guru'): ?>
        Anda masuk sebagai <strong>Guru</strong>. Anda dapat melihat dan mengelola data mata pelajaran serta pengajaran.
      <?php elseif ($role_login === 'siswa'): ?>
        Anda masuk sebagai <strong>Siswa</strong>. Anda dapat melihat data profil pembelajaran Anda.
      <?php else: ?>
        Selamat datang di sistem SIPN.
      <?php endif; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Statistik Cards Row -->
  <div class="row g-3 mb-4">
    <!-- Card User -->
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card shadow-sm h-100 p-3 bg-white">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-secondary small fw-medium text-uppercase">Total User</div>
            <h2 class="fw-bold text-dark my-1"><?= number_format($total_users) ?></h2>
            <div class="small text-muted">
              <span class="text-danger fw-semibold"><?= $admin_count ?></span> Admin &bull; 
              <span class="text-primary fw-semibold"><?= $guru_user_count ?></span> Guru &bull; 
              <span class="text-success fw-semibold"><?= $siswa_user_count ?></span> Siswa
            </div>
          </div>
          <div class="stat-icon bg-primary bg-opacity-10 text-primary">
            <i class="bi bi-people-fill"></i>
          </div>
        </div>
        <hr class="my-2 border-light-subtle">
        <div class="d-flex justify-content-between align-items-center">
          <a href="tabel_users.php" class="small text-decoration-none text-primary fw-semibold">
            Lihat Data <i class="bi bi-arrow-right"></i>
          </a>
          <a href="form3.php" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.75rem;">
            + Tambah
          </a>
        </div>
      </div> 
    </div>

    <!-- Card Siswa -->
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card shadow-sm h-100 p-3 bg-white">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-secondary small fw-medium text-uppercase">Data Siswa</div>
            <h2 class="fw-bold text-dark my-1"><?= number_format($total_siswa) ?></h2>
            <div class="small text-muted">Siswa terdaftar di sistem</div>
          </div>
          <div class="stat-icon bg-success bg-opacity-10 text-success">
            <i class="bi bi-mortarboard-fill"></i>
          </div>
        </div>
        <hr class="my-2 border-light-subtle">
        <div class="d-flex justify-content-between align-items-center">
          <a href="tabel_siswa.php" class="small text-decoration-none text-success fw-semibold">
            Lihat Siswa <i class="bi bi-arrow-right"></i>
          </a>
          <a href="form2.php" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 0.75rem;">
            + Tambah
          </a>
        </div>
      </div>
    </div>

    <!-- Card Guru -->
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card shadow-sm h-100 p-3 bg-white">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-secondary small fw-medium text-uppercase">Data Guru</div>
            <h2 class="fw-bold text-dark my-1"><?= number_format($total_guru) ?></h2>
            <div class="small text-muted">Tenaga pengajar terdaftar</div>
          </div>
          <div class="stat-icon bg-warning bg-opacity-10 text-warning">
            <i class="bi bi-person-workspace"></i>
          </div>
        </div>
        <hr class="my-2 border-light-subtle">
        <div class="d-flex justify-content-between align-items-center">
          <a href="tabel_guru.php" class="small text-decoration-none text-dark fw-semibold">
            Lihat Guru <i class="bi bi-arrow-right"></i>
          </a>
          <a href="form3.php" class="btn btn-outline-warning btn-sm py-0 px-2 text-dark" style="font-size: 0.75rem;">
            + Tambah
          </a>
        </div>
      </div>
    </div>

    <!-- Card Mapel -->
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card shadow-sm h-100 p-3 bg-white">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-secondary small fw-medium text-uppercase">Mata Pelajaran</div>
            <h2 class="fw-bold text-dark my-1"><?= number_format($total_mapel) ?></h2>
            <div class="small text-muted">Mata pelajaran aktif</div>
          </div>
          <div class="stat-icon bg-info bg-opacity-10 text-info">
            <i class="bi bi-journal-bookmark-fill"></i>
          </div>
        </div>
        <hr class="my-2 border-light-subtle">
        <div class="d-flex justify-content-between align-items-center">
          <a href="tabel_mapel.php" class="small text-decoration-none text-info fw-semibold">
            Lihat Mapel <i class="bi bi-arrow-right"></i>
          </a>
          <a href="form4.php" class="btn btn-outline-info btn-sm py-0 px-2" style="font-size: 0.75rem;">
            + Tambah
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Menu Navigasi Cepat (Quick Access) -->
  <div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-4">
      <h5 class="fw-bold mb-3 text-dark">
        <i class="bi bi-grid-fill text-primary me-2"></i>Akses Cepat Menu SIPN
      </h5>
      <div class="row g-3">
        <!-- Kelola User -->
        <div class="col-md-6 col-lg-3">
          <a href="tabel_users.php" class="menu-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
              <div class="stat-icon bg-primary bg-opacity-10 text-primary fs-5">
                <i class="bi bi-person-lines-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Tabel User</h6>
                <small class="text-muted">Kelola akun admin, guru, & siswa</small>
              </div>
            </div>
          </a>
        </div>

        <!-- Kelola Siswa -->
        <div class="col-md-6 col-lg-3">
          <a href="tabel_siswa.php" class="menu-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
              <div class="stat-icon bg-success bg-opacity-10 text-success fs-5">
                <i class="bi bi-person-video3"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Tabel Siswa</h6>
                <small class="text-muted">Data NIS, kelas, & profil siswa</small>
              </div>
            </div>
          </a>
        </div>

        <!-- Kelola Guru -->
        <div class="col-md-6 col-lg-3">
          <a href="tabel_guru.php" class="menu-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
              <div class="stat-icon bg-warning bg-opacity-10 text-warning fs-5">
                <i class="bi bi-person-workspace"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Tabel Guru</h6>
                <small class="text-muted">Data NIP & nama guru pengajar</small>
              </div>
            </div>
          </a>
        </div>

        <!-- Kelola Mapel -->
        <div class="col-md-6 col-lg-3">
          <a href="tabel_mapel.php" class="menu-card p-3 h-100">
            <div class="d-flex align-items-center gap-3">
              <div class="stat-icon bg-info bg-opacity-10 text-info fs-5">
                <i class="bi bi-journal-bookmark-fill"></i>
              </div>
              <div>
                <h6 class="fw-bold mb-1">Tabel Mapel</h6>
                <small class="text-muted">Daftar kode & pengampu mapel</small>
              </div>
            </div>
          </a>
        </div>
      </div>

      <!-- Baris Tambah Data -->
      <hr class="my-4 border-light-subtle">
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="small fw-bold text-secondary text-uppercase me-2">Formulir Input:</span>
        <a href="form1.php" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-shield-plus me-1"></i> Form User Admin (form1)
        </a>
        <a href="form2.php" class="btn btn-outline-success btn-sm">
          <i class="bi bi-person-plus me-1"></i> Form Tambah Siswa (form2)
        </a>
        <a href="form3.php" class="btn btn-outline-primary btn-sm">
          <i class="bi bi-person-plus-fill me-1"></i> Form Tambah User Dinamis (form3)
        </a>
        <a href="form4.php" class="btn btn-outline-info btn-sm text-dark">
          <i class="bi bi-bookmark-plus me-1"></i> Form Tambah Mapel (form4)
        </a>
        <a href="nilai.php" class="btn btn-warning btn-sm fw-semibold text-dark shadow-sm">
          <i class="bi bi-award-fill me-1"></i> Kelola / Lihat Nilai (nilai.php)
        </a>
      </div>
    </div>
  </div>

  <!-- User Terbaru & Ringkasan Sistem -->
  <div class="row g-4 mb-4">
    <!-- Tabel User Terbaru -->
    <div class="col-lg-8">
      <div class="card shadow-sm border-0 h-100 bg-white">
        <div class="card-header bg-transparent border-0 pt-3 px-4 d-flex justify-content-between align-items-center">
          <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history me-1 text-primary"></i> User Terdaftar Terbaru
          </h6>
          <a href="tabel_users.php" class="small text-decoration-none">Lihat Semua User</a>
        </div>
        <div class="card-body px-4 pb-4 pt-2">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th scope="col" style="width: 10%;">ID</th>
                  <th scope="col">Username</th>
                  <th scope="col" style="width: 25%;">Role</th>
                  <th scope="col" style="width: 30%;">Waktu Dibuat</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($res_recent_users) && mysqli_num_rows($res_recent_users) > 0) {
                    while ($usr = mysqli_fetch_assoc($res_recent_users)) {
                        $role = $usr['role'] ?? 'user';
                        $badge_class = 'bg-secondary';
                        if ($role === 'admin') $badge_class = 'bg-danger';
                        elseif ($role === 'guru') $badge_class = 'bg-primary';
                        elseif ($role === 'siswa') $badge_class = 'bg-success';
                ?>
                  <tr>
                    <td><span class="badge bg-light text-dark border">#<?= htmlspecialchars($usr['id']) ?></span></td>
                    <td class="fw-medium text-dark"><?= htmlspecialchars($usr['username']) ?></td>
                    <td>
                      <span class="badge <?= $badge_class ?>">
                        <?= htmlspecialchars(ucfirst($role)) ?>
                      </span>
                    </td>
                    <td class="text-muted small">
                      <?= htmlspecialchars($usr['created_at'] ?? '-') ?>
                    </td>
                  </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center text-muted py-3'>Belum ada data user.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Status Koneksi & Informasi Singkat -->
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 h-100 bg-white">
        <div class="card-header bg-transparent border-0 pt-3 px-4">
          <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-hdd-network-fill me-1 text-success"></i> Status Sistem
          </h6>
        </div>
        <div class="card-body px-4 pb-4 pt-2">
          <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span class="text-secondary small">Koneksi Database</span>
              <?php if ($koneksi): ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                  <i class="bi bi-check-circle-fill me-1"></i> Terhubung
                </span>
              <?php else: ?>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                  <i class="bi bi-x-circle-fill me-1"></i> Terputus
                </span>
              <?php endif; ?>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span class="text-secondary small">Nama Database</span>
              <span class="fw-medium text-dark small"><?= htmlspecialchars($db ?? 'pak_gugun') ?></span>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span class="text-secondary small">Server Host</span>
              <span class="fw-medium text-dark small"><?= htmlspecialchars($host ?? 'localhost') ?></span>
            </li>
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
              <span class="text-secondary small">Waktu Server</span>
              <span class="fw-medium text-dark small"><?= date('H:i, d M Y') ?></span>
            </li>
          </ul>

          <div class="p-3 bg-light rounded-3">
            <div class="small fw-bold text-dark mb-1">
              <i class="bi bi-lightbulb-fill text-warning me-1"></i> Tips Navigasi
            </div>
            <p class="small text-muted mb-0">
              Gunakan bilah menu di atas untuk mengakses data tabel secara langsung atau menginputkan data baru melalui formulir.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<?php
require_once __DIR__ . '/footer.php';
?>
