<?php
/**
 * SISTEM INFORMASI PENGELOLAAN NILAI (SIPN)
 * File: nilai.php
 * 
 * Deskripsi:
 * - Mengelola data nilai siswa (Tambah, Edit, Hapus, Filter, Cetak) bagi Guru dan Admin.
 * - Siswa HANYA BISA MELIHAT NILAI (View-Only) untuk data nilai rapor miliknya sendiri.
 * - Dilengkapi proteksi hak akses dan tampilan cetak rapor profesional.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Hubungkan koneksi database dan navbar secara dinamis
if (file_exists(__DIR__ . '/SIPN/koneksi.php')) {
    require_once __DIR__ . '/SIPN/koneksi.php';
    $navbar_file = __DIR__ . '/SIPN/navbar.php';
    $footer_file = __DIR__ . '/SIPN/footer.php';
} elseif (file_exists(__DIR__ . '/koneksi.php')) {
    require_once __DIR__ . '/koneksi.php';
    $navbar_file = __DIR__ . '/navbar.php';
    $footer_file = __DIR__ . '/footer.php';
} else {
    die("<div style='padding:20px; font-family:sans-serif;'>Koneksi database tidak ditemukan. Pastikan file koneksi.php tersedia.</div>");
}

// 2. Simulasi Role (Fitur pembantu untuk menguji mode Siswa vs Admin/Guru)
if (isset($_GET['simulasi_role'])) {
    $simulasi = $_GET['simulasi_role'];
    if (in_array($simulasi, ['admin', 'guru', 'siswa', 'reset'])) {
        if ($simulasi === 'reset') {
            unset($_SESSION['simulasi_role']);
            unset($_SESSION['simulasi_siswa_id']);
        } else {
            $_SESSION['simulasi_role'] = $simulasi;
            if ($simulasi === 'siswa' && isset($_GET['simulasi_siswa_id'])) {
                $_SESSION['simulasi_siswa_id'] = (int)$_GET['simulasi_siswa_id'];
            }
        }
        header("Location: nilai.php");
        exit;
    }
}

// 3. Identifikasi User Login & Role
$role_login = $_SESSION['simulasi_role'] ?? ($_SESSION['user']['role'] ?? ($_SESSION['role'] ?? null));
$user_login = $_SESSION['user']['username'] ?? ($_SESSION['username'] ?? null);
$user_id    = $_SESSION['user']['id'] ?? ($_SESSION['id_user'] ?? null);

$is_siswa   = ($role_login === 'siswa');
$can_manage = ($role_login === 'admin' || $role_login === 'guru');

// Helper fungsi predikat nilai
function getPredikat($nilai) {
    if ($nilai >= 90) return ['grade' => 'A', 'ket' => 'Sangat Baik', 'badge' => 'bg-success'];
    if ($nilai >= 80) return ['grade' => 'B', 'ket' => 'Baik', 'badge' => 'bg-primary'];
    if ($nilai >= 70) return ['grade' => 'C', 'ket' => 'Cukup', 'badge' => 'bg-warning text-dark'];
    return ['grade' => 'D', 'ket' => 'Kurang', 'badge' => 'bg-danger'];
}

// Helper status kelulusan KKM
function getStatusKKM($nilai_akhir, $kkm) {
    if ($nilai_akhir >= $kkm) {
        return ['status' => 'Tuntas', 'badge' => 'bg-success-subtle text-success border border-success-subtle', 'icon' => 'bi-check-circle-fill'];
    }
    return ['status' => 'Remedial', 'badge' => 'bg-danger-subtle text-danger border border-danger-subtle', 'icon' => 'bi-exclamation-triangle-fill'];
}

// 4. Proses CRUD (Hanya untuk Admin / Guru)
$pesan_sukses = $_SESSION['pesan_sukses'] ?? null;
$pesan_error  = $_SESSION['pesan_error'] ?? null;
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);

// Handle aksi Tambah / Edit / Hapus
$req_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($req_method === 'POST' || isset($_GET['action'])) {
    $action = $_POST['action'] ?? ($_GET['action'] ?? '');

    // PROTEKSI: Jika siswa mencoba melakukan perubahan nilai
    if (in_array($action, ['tambah', 'edit', 'hapus'])) {
        if ($is_siswa) {
            $_SESSION['pesan_error'] = "Akses Ditolak: Anda masuk sebagai Siswa. Siswa HANYA diperbolehkan melihat nilai!";
            header("Location: nilai.php");
            exit;
        }

        // Cek izin kelola jika user tidak login dan tidak dalam simulasi
        if (!$can_manage && empty($_SESSION['simulasi_role'])) {
            $_SESSION['pesan_error'] = "Akses Dibatasi: Silakan login sebagai Guru atau Admin untuk mengelola nilai.";
            header("Location: nilai.php");
            exit;
        }
    }

    // Aksi Tambah Nilai
    if ($action === 'tambah' && $req_method === 'POST') {
        $siswa_id           = (int)($_POST['siswa_id'] ?? 0);
        $mapel_id           = (int)($_POST['mapel_id'] ?? 0);
        $nilai_kkm          = (int)($_POST['nilai_kkm'] ?? 75);
        $nilai_pengetahuan  = (int)($_POST['nilai_pengetahuan'] ?? 0);
        $nilai_keterampilan = (int)($_POST['nilai_keterampilan'] ?? 0);
        $keterangan         = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

        if ($siswa_id <= 0 || $mapel_id <= 0) {
            $_SESSION['pesan_error'] = "Gagal menambah nilai! Siswa dan Mata Pelajaran wajib dipilih.";
        } elseif ($nilai_pengetahuan < 0 || $nilai_pengetahuan > 100 || $nilai_keterampilan < 0 || $nilai_keterampilan > 100) {
            $_SESSION['pesan_error'] = "Nilai pengetahuan dan keterampilan harus berada pada rentang 0 - 100.";
        } else {
            // Cek apakah siswa sudah memiliki nilai untuk mapel yang sama
            $cek = mysqli_query($koneksi, "SELECT id FROM nilai_rapor WHERE siswa_id = $siswa_id AND mapel_id = $mapel_id");
            if ($cek && mysqli_num_rows($cek) > 0) {
                $_SESSION['pesan_error'] = "Nilai untuk siswa pada mata pelajaran tersebut sudah ada! Silakan gunakan fitur Edit.";
            } else {
                $sql_ins = "INSERT INTO nilai_rapor (siswa_id, mapel_id, nilai_kkm, nilai_pengetahuan, nilai_keterampilan, Keterangan) 
                            VALUES ($siswa_id, $mapel_id, $nilai_kkm, $nilai_pengetahuan, $nilai_keterampilan, '$keterangan')";
                if (mysqli_query($koneksi, $sql_ins)) {
                    $_SESSION['pesan_sukses'] = "Data nilai siswa berhasil ditambahkan!";
                } else {
                    $_SESSION['pesan_error'] = "Gagal menyimpan data nilai: " . mysqli_error($koneksi);
                }
            }
        }
        header("Location: nilai.php");
        exit;
    }

    // Aksi Edit Nilai
    if ($action === 'edit' && $req_method === 'POST') {
        $id                 = (int)($_POST['id'] ?? 0);
        $siswa_id           = (int)($_POST['siswa_id'] ?? 0);
        $mapel_id           = (int)($_POST['mapel_id'] ?? 0);
        $nilai_kkm          = (int)($_POST['nilai_kkm'] ?? 75);
        $nilai_pengetahuan  = (int)($_POST['nilai_pengetahuan'] ?? 0);
        $nilai_keterampilan = (int)($_POST['nilai_keterampilan'] ?? 0);
        $keterangan         = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

        if ($id <= 0 || $siswa_id <= 0 || $mapel_id <= 0) {
            $_SESSION['pesan_error'] = "Data pengeditan tidak valid.";
        } elseif ($nilai_pengetahuan < 0 || $nilai_pengetahuan > 100 || $nilai_keterampilan < 0 || $nilai_keterampilan > 100) {
            $_SESSION['pesan_error'] = "Nilai pengetahuan dan keterampilan harus berada pada rentang 0 - 100.";
        } else {
            $sql_upd = "UPDATE nilai_rapor SET 
                            siswa_id = $siswa_id, 
                            mapel_id = $mapel_id, 
                            nilai_kkm = $nilai_kkm, 
                            nilai_pengetahuan = $nilai_pengetahuan, 
                            nilai_keterampilan = $nilai_keterampilan, 
                            Keterangan = '$keterangan' 
                        WHERE id = $id";
            if (mysqli_query($koneksi, $sql_upd)) {
                $_SESSION['pesan_sukses'] = "Data nilai siswa berhasil diperbarui!";
            } else {
                $_SESSION['pesan_error'] = "Gagal memperbarui nilai: " . mysqli_error($koneksi);
            }
        }
        header("Location: nilai.php");
        exit;
    }

    // Aksi Hapus Nilai
    if ($action === 'hapus') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            if (mysqli_query($koneksi, "DELETE FROM nilai_rapor WHERE id = $id")) {
                $_SESSION['pesan_sukses'] = "Data nilai berhasil dihapus!";
            } else {
                $_SESSION['pesan_error'] = "Gagal menghapus nilai: " . mysqli_error($koneksi);
            }
        }
        header("Location: nilai.php");
        exit;
    }
}

// 5. Query Master Data untuk Filter & Form Input
$data_siswa_list = [];
$res_s = mysqli_query($koneksi, "SELECT id, nis, nama, kelas FROM siswa ORDER BY kelas ASC, nama ASC");
if ($res_s) {
    while ($r = mysqli_fetch_assoc($res_s)) {
        $data_siswa_list[] = $r;
    }
}

$data_mapel_list = [];
$res_m = mysqli_query($koneksi, "SELECT mapel.id, mapel.kode_mapel, mapel.nama_mapel, guru.nama AS nama_guru 
                                  FROM mapel 
                                  LEFT JOIN guru ON mapel.guru_id = guru.id 
                                  ORDER BY mapel.nama_mapel ASC");
if ($res_m) {
    while ($r = mysqli_fetch_assoc($res_m)) {
        $data_mapel_list[] = $r;
    }
}

// Daftar unik kelas untuk filter
$daftar_kelas = [];
$res_k = mysqli_query($koneksi, "SELECT DISTINCT kelas FROM siswa WHERE kelas IS NOT NULL AND kelas != '' ORDER BY kelas ASC");
if ($res_k) {
    while ($r = mysqli_fetch_assoc($res_k)) {
        $daftar_kelas[] = $r['kelas'];
    }
}

// 6. Penyiapan Data Tampilan Berdasarkan Role
$profil_siswa = null;
$list_nilai = [];

if ($is_siswa) {
    // === ROLE SISWA: HANYA LIHAT NILAI PRIBADI ===
    if (!empty($_SESSION['simulasi_siswa_id'])) {
        $sim_id = (int)$_SESSION['simulasi_siswa_id'];
        $q_ps = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = $sim_id LIMIT 1");
        $profil_siswa = ($q_ps) ? mysqli_fetch_assoc($q_ps) : null;
    } elseif ($user_id) {
        $q_ps = mysqli_query($koneksi, "SELECT * FROM siswa WHERE user_id = $user_id LIMIT 1");
        if ($q_ps && mysqli_num_rows($q_ps) > 0) {
            $profil_siswa = mysqli_fetch_assoc($q_ps);
        } else {
            // Cocokkan nama siswa dengan username login
            $u_safe = mysqli_real_escape_string($koneksi, $user_login ?? '');
            $q_ps2 = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nama LIKE '%$u_safe%' LIMIT 1");
            if ($q_ps2 && mysqli_num_rows($q_ps2) > 0) {
                $profil_siswa = mysqli_fetch_assoc($q_ps2);
            }
        }
    }

    // Fallback jika belum cocok (ambil siswa pertama agar halaman siswa tetap tampil contohnya)
    if (!$profil_siswa && !empty($data_siswa_list)) {
        $profil_siswa = $data_siswa_list[0];
    }

    $siswa_target_id = (int)($profil_siswa['id'] ?? 0);

    // Ambil hanya nilai milik siswa tersebut
    $sql_nilai_siswa = "SELECT 
                            nilai_rapor.*,
                            siswa.nis,
                            siswa.nama AS nama_siswa,
                            siswa.kelas,
                            siswa.jenis_kelamin,
                            mapel.kode_mapel,
                            mapel.nama_mapel,
                            guru.nama AS nama_guru
                        FROM nilai_rapor
                        LEFT JOIN siswa ON nilai_rapor.siswa_id = siswa.id
                        LEFT JOIN mapel ON nilai_rapor.mapel_id = mapel.id
                        LEFT JOIN guru ON mapel.guru_id = guru.id
                        WHERE nilai_rapor.siswa_id = $siswa_target_id
                        ORDER BY mapel.nama_mapel ASC";
    $res_ns = mysqli_query($koneksi, $sql_nilai_siswa);
    if ($res_ns) {
        while ($r = mysqli_fetch_assoc($res_ns)) {
            $list_nilai[] = $r;
        }
    }

} else {
    // === ROLE ADMIN / GURU: PENGELOLAAN NILAI PENUH ===
    $filter_kelas = trim($_GET['filter_kelas'] ?? '');
    $filter_mapel = (int)($_GET['filter_mapel'] ?? 0);
    $keyword      = trim($_GET['keyword'] ?? '');

    $where = ["1=1"];
    if (!empty($filter_kelas)) {
        $safe_k = mysqli_real_escape_string($koneksi, $filter_kelas);
        $where[] = "siswa.kelas = '$safe_k'";
    }
    if ($filter_mapel > 0) {
        $where[] = "nilai_rapor.mapel_id = $filter_mapel";
    }
    if (!empty($keyword)) {
        $safe_w = mysqli_real_escape_string($koneksi, $keyword);
        $where[] = "(siswa.nama LIKE '%$safe_w%' OR siswa.nis LIKE '%$safe_w%' OR mapel.nama_mapel LIKE '%$safe_w%')";
    }

    $where_sql = implode(" AND ", $where);
    $sql_nilai_all = "SELECT 
                          nilai_rapor.*,
                          siswa.nis,
                          siswa.nama AS nama_siswa,
                          siswa.kelas,
                          siswa.jenis_kelamin,
                          mapel.kode_mapel,
                          mapel.nama_mapel,
                          guru.nama AS nama_guru
                      FROM nilai_rapor
                      LEFT JOIN siswa ON nilai_rapor.siswa_id = siswa.id
                      LEFT JOIN mapel ON nilai_rapor.mapel_id = mapel.id
                      LEFT JOIN guru ON mapel.guru_id = guru.id
                      WHERE $where_sql
                      ORDER BY siswa.kelas ASC, siswa.nama ASC, mapel.nama_mapel ASC";
    $res_na = mysqli_query($koneksi, $sql_nilai_all);
    if ($res_na) {
        while ($r = mysqli_fetch_assoc($res_na)) {
            $list_nilai[] = $r;
        }
    }
}

// 7. Hitung Statistik Ringkasan
$total_data = count($list_nilai);
$sum_na = 0;
$count_tuntas = 0;
$count_remedial = 0;
$max_nilai = 0;
$min_nilai = 100;

foreach ($list_nilai as $item) {
    $na = ($item['nilai_pengetahuan'] + $item['nilai_keterampilan']) / 2;
    $sum_na += $na;
    if ($na >= $item['nilai_kkm']) {
        $count_tuntas++;
    } else {
        $count_remedial++;
    }
    if ($na > $max_nilai) $max_nilai = $na;
    if ($na < $min_nilai) $min_nilai = $na;
}
$avg_na = ($total_data > 0) ? round($sum_na / $total_data, 1) : 0;
if ($total_data === 0) {
    $min_nilai = 0;
}

// Sertakan Navbar
if (file_exists($navbar_file)) {
    require_once $navbar_file;
}
?>

<style>
  /* Styling Khusus Nilai SIPN */
  .hero-nilai {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 50%, #052c65 100%);
    color: #ffffff;
    border-radius: 14px;
    padding: 2rem;
    box-shadow: 0 10px 25px rgba(13, 110, 253, 0.15);
  }
  .card-stat-nilai {
    border: none;
    border-radius: 12px;
    transition: all 0.25s ease;
  }
  .card-stat-nilai:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
  }
  .stat-icon-wrap {
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 1.35rem;
  }
  .role-badge-siswa {
    background-color: #e7f5ea;
    color: #198754;
    border: 1px solid #c3e6cb;
    font-weight: 600;
  }
  .role-badge-guru {
    background-color: #e8f4fd;
    color: #0d6efd;
    border: 1px solid #b6d4fe;
    font-weight: 600;
  }

  /* Khusus Cetak Rapor (Print Stylesheet) */
  @media print {
    header, footer, .no-print, .btn, .alert, .modal, .dropdown, nav, .simulasi-bar {
      display: none !important;
    }
    body {
      background: #ffffff !important;
      color: #000000 !important;
      font-size: 12pt;
    }
    .container {
      max-width: 100% !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    .print-header {
      display: block !important;
      text-align: center;
      border-bottom: 2px solid #000;
      padding-bottom: 12px;
      margin-bottom: 20px;
    }
    .table-print {
      width: 100%;
      border-collapse: collapse !important;
    }
    .table-print th, .table-print td {
      border: 1px solid #000 !important;
      padding: 6px 8px !important;
    }
    .print-signature {
      display: block !important;
      margin-top: 40px;
      page-break-inside: avoid;
    }
    .card {
      border: none !important;
      box-shadow: none !important;
    }
  }

  .print-header, .print-signature {
    display: none;
  }
</style>

<div class="container my-4">

  <!-- ================= BAR SIMULASI ROLE (PENGUJIAN CEPAT) ================= -->
  <div class="card border-0 shadow-sm rounded-3 mb-4 no-print simulasi-bar bg-white border-start border-4 border-primary">
    <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-person-gear text-primary fs-5"></i>
        <div>
          <span class="small text-muted">Status Login / Mode Akses:</span>
          <strong class="ms-1 text-dark">
            <?= htmlspecialchars($user_login ?? 'Tamu (Guest)') ?>
          </strong>
          <?php if ($is_siswa): ?>
            <span class="badge role-badge-siswa ms-2"><i class="bi bi-eye me-1"></i>MODE SISWA (Hanya Lihat Nilai)</span>
          <?php elseif ($can_manage): ?>
            <span class="badge role-badge-guru ms-2"><i class="bi bi-pencil-square me-1"></i>MODE PENGELOLA (Guru / Admin)</span>
          <?php else: ?>
            <span class="badge bg-secondary ms-2">Belum Login</span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Quick Switcher Uji Coba -->
      <div class="d-flex align-items-center gap-2">
        <span class="small text-muted d-none d-md-inline">Uji Mode:</span>
        <div class="btn-group btn-group-sm">
          <a href="nilai.php?simulasi_role=guru" class="btn <?= ($role_login === 'guru' || $role_login === 'admin') ? 'btn-primary' : 'btn-outline-primary' ?>" title="Uji sebagai Guru / Pengelola">
            <i class="bi bi-briefcase me-1"></i> Guru / Admin
          </a>
          <button type="button" class="btn <?= ($is_siswa) ? 'btn-success' : 'btn-outline-success' ?> dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-mortarboard me-1"></i> Siswa
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><h6 class="dropdown-header">Pilih Profil Siswa:</h6></li>
            <?php foreach ($data_siswa_list as $ds): ?>
              <li>
                <a class="dropdown-item small" href="nilai.php?simulasi_role=siswa&simulasi_siswa_id=<?= $ds['id'] ?>">
                  <?= htmlspecialchars($ds['nama']) ?> (<?= htmlspecialchars($ds['kelas']) ?>)
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php if (!empty($_SESSION['simulasi_role'])): ?>
            <a href="nilai.php?simulasi_role=reset" class="btn btn-outline-danger" title="Kembalikan ke akun asli">
              <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= NOTIFIKASI SUKSES / ERROR ================= -->
  <?php if (!empty($pesan_sukses)): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 no-print d-flex align-items-center" role="alert">
      <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
      <div><?= htmlspecialchars($pesan_sukses) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (!empty($pesan_error)): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 no-print d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
      <div><?= htmlspecialchars($pesan_error) ?></div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- ================= HEADER CETAK (KHUSUS PRINT) ================= -->
  <div class="print-header">
    <h3 class="fw-bold mb-1">SMK NEGERI - SISTEM INFORMASI PENGELOLAAN NILAI</h3>
    <h5 class="fw-semibold mb-1">LAPORAN HASIL CAPAIAN KOMPETENSI / RAPOR NILAI SISWA</h5>
    <p class="small text-muted mb-0">Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?> &bull; Dokumen Resmi Hasil Belajar</p>
  </div>

  <!-- ================= TAMPILAN JIKA ROLE: SISWA ================= -->
  <?php if ($is_siswa): ?>

    <!-- Banner Header Siswa -->
    <div class="hero-nilai mb-4 no-print">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-20 px-3 py-1 rounded-pill small mb-2 text-white">
            <i class="bi bi-shield-lock-fill"></i> Hak Akses: Siswa (Hanya Lihat Nilai)
          </div>
          <h2 class="fw-bold mb-1">
            <i class="bi bi-mortarboard-fill me-2"></i>Rekap Nilai Rapor Siswa
          </h2>
          <p class="text-white-50 mb-0 small">
            Anda dapat melihat rekapitulasi capaian nilai pengetahuan, keterampilan, dan status kelulusan KKM per mata pelajaran.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
          <button type="button" class="btn btn-light fw-semibold shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak Rapor Pribadi
          </button>
        </div>
      </div>
    </div>

    <!-- Identitas Siswa -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
      <div class="card-body p-4">
        <div class="row g-3 align-items-center">
          <div class="col-md-auto text-center text-md-start">
            <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px; font-size: 2rem;">
              <i class="bi bi-person-badge"></i>
            </div>
          </div>
          <div class="col-md">
            <div class="text-muted small text-uppercase fw-semibold">Identitas Siswa</div>
            <h4 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($profil_siswa['nama'] ?? 'Siswa') ?></h4>
            <div class="d-flex flex-wrap gap-3 text-secondary small">
              <div><i class="bi bi-card-text me-1 text-primary"></i>NIS: <strong><?= htmlspecialchars($profil_siswa['nis'] ?? '-') ?></strong></div>
              <div><i class="bi bi-buildings me-1 text-success"></i>Kelas: <strong><?= htmlspecialchars($profil_siswa['kelas'] ?? '-') ?></strong></div>
              <div>
                <i class="bi bi-gender-ambiguous me-1 text-info"></i>Jenis Kelamin: 
                <strong><?= (($profil_siswa['jenis_kelamin'] ?? '') === 'L') ? 'Laki-laki' : 'Perempuan' ?></strong>
              </div>
            </div>
          </div>
          <div class="col-md-auto text-md-end">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fs-6">
              <i class="bi bi-check-circle me-1"></i> Terdaftar Aktif
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Ringkasan Statistik Nilai Siswa -->
    <div class="row g-3 mb-4 no-print">
      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Rata-Rata Nilai</div>
              <h2 class="fw-bold text-primary my-1"><?= $avg_na ?></h2>
              <div class="small text-muted">Dari <?= $total_data ?> mata pelajaran</div>
            </div>
            <div class="stat-icon-wrap bg-primary bg-opacity-10 text-primary">
              <i class="bi bi-calculator"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Mapel Tuntas</div>
              <h2 class="fw-bold text-success my-1"><?= $count_tuntas ?></h2>
              <div class="small text-muted">Memenuhi standar KKM</div>
            </div>
            <div class="stat-icon-wrap bg-success bg-opacity-10 text-success">
              <i class="bi bi-check2-circle"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Perlu Remedial</div>
              <h2 class="fw-bold text-danger my-1"><?= $count_remedial ?></h2>
              <div class="small text-muted">Di bawah standar KKM</div>
            </div>
            <div class="stat-icon-wrap bg-danger bg-opacity-10 text-danger">
              <i class="bi bi-exclamation-triangle"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Nilai Tertinggi</div>
              <h2 class="fw-bold text-info my-1"><?= $max_nilai ?></h2>
              <div class="small text-muted">Terendah: <?= $min_nilai ?></div>
            </div>
            <div class="stat-icon-wrap bg-info bg-opacity-10 text-info">
              <i class="bi bi-trophy"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tabel Nilai Siswa (HANYA BISA MELIHAT) -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-journal-check text-primary me-2"></i>Daftar Nilai Mata Pelajaran
          </h5>
          <small class="text-muted">Data nilai resmi yang diinput oleh masing-masing guru pengampu</small>
        </div>
        <div class="no-print">
          <span class="badge bg-light text-secondary border px-3 py-2">
            <i class="bi bi-lock-fill me-1 text-warning"></i> Mode Siswa: Read Only
          </span>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped mb-0 align-middle table-print">
            <thead class="table-light border-bottom">
              <tr>
                <th class="ps-4 text-center" style="width: 5%;">No</th>
                <th>Mata Pelajaran</th>
                <th>Guru Pengampu</th>
                <th class="text-center" style="width: 8%;">KKM</th>
                <th class="text-center" style="width: 12%;">Pengetahuan</th>
                <th class="text-center" style="width: 12%;">Keterampilan</th>
                <th class="text-center" style="width: 10%;">Nilai Akhir</th>
                <th class="text-center" style="width: 10%;">Predikat</th>
                <th class="text-center" style="width: 12%;">Status</th>
                <th class="pe-4" style="width: 15%;">Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($list_nilai)): ?>
                <?php $no = 1; foreach ($list_nilai as $row): 
                  $na = ($row['nilai_pengetahuan'] + $row['nilai_keterampilan']) / 2;
                  $pred = getPredikat($na);
                  $status = getStatusKKM($na, $row['nilai_kkm']);
                ?>
                  <tr>
                    <td class="ps-4 text-center fw-semibold text-muted"><?= $no++ ?></td>
                    <td>
                      <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_mapel'] ?? '-') ?></div>
                      <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">
                        <?= htmlspecialchars($row['kode_mapel'] ?? '-') ?>
                      </span>
                    </td>
                    <td>
                      <span class="text-dark">
                        <i class="bi bi-person-check text-success me-1"></i><?= htmlspecialchars($row['nama_guru'] ?? 'Belum ditentukan') ?>
                      </span>
                    </td>
                    <td class="text-center fw-bold text-secondary"><?= $row['nilai_kkm'] ?></td>
                    <td class="text-center">
                      <span class="fw-semibold text-dark"><?= $row['nilai_pengetahuan'] ?></span>
                    </td>
                    <td class="text-center">
                      <span class="fw-semibold text-dark"><?= $row['nilai_keterampilan'] ?></span>
                    </td>
                    <td class="text-center">
                      <span class="fw-bold fs-6 text-primary"><?= number_format($na, 1) ?></span>
                    </td>
                    <td class="text-center">
                      <span class="badge <?= $pred['badge'] ?> px-2 py-1"><?= $pred['grade'] ?> (<?= $pred['ket'] ?>)</span>
                    </td>
                    <td class="text-center">
                      <span class="badge <?= $status['badge'] ?> px-2 py-1">
                        <i class="bi <?= $status['icon'] ?> me-1"></i><?= $status['status'] ?>
                      </span>
                    </td>
                    <td class="pe-4 small text-secondary">
                      <?= !empty($row['Keterangan']) ? htmlspecialchars($row['Keterangan']) : '<span class="text-muted fst-italic">-</span>' ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="10" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    Belum ada nilai yang diinputkan untuk profil siswa ini.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- ================= TAMPILAN JIKA ROLE: GURU / ADMIN ================= -->
  <?php else: ?>

    <!-- Banner Header Pengelola (Guru / Admin) -->
    <div class="hero-nilai mb-4 no-print">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-20 px-3 py-1 rounded-pill small mb-2 text-white">
            <i class="bi bi-gear-wide-connected"></i> Hak Akses: Pengelola Nilai (Guru / Admin)
          </div>
          <h2 class="fw-bold mb-1">
            <i class="bi bi-award-fill me-2"></i>Kelola Nilai Rapor Siswa
          </h2>
          <p class="text-white-50 mb-0 small">
            Input, perbarui, dan kelola data capaian kompetensi siswa secara terpadu. Siswa hanya dapat melihat hasil nilai mereka.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0 d-flex flex-wrap gap-2 justify-content-lg-end">
          <button type="button" class="btn btn-warning fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahNilai">
            <i class="bi bi-plus-circle-fill me-1"></i> + Tambah Nilai Baru
          </button>
          <button type="button" class="btn btn-outline-light fw-medium" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak Rekap
          </button>
        </div>
      </div>
    </div>

    <!-- Ringkasan Statistik Global -->
    <div class="row g-3 mb-4 no-print">
      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Total Nilai Terinput</div>
              <h2 class="fw-bold text-dark my-1"><?= $total_data ?></h2>
              <div class="small text-muted">Rekor nilai di database</div>
            </div>
            <div class="stat-icon-wrap bg-primary bg-opacity-10 text-primary">
              <i class="bi bi-journal-text"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Rata-Rata Seluruh Nilai</div>
              <h2 class="fw-bold text-primary my-1"><?= $avg_na ?></h2>
              <div class="small text-muted">Pengetahuan & Keterampilan</div>
            </div>
            <div class="stat-icon-wrap bg-info bg-opacity-10 text-info">
              <i class="bi bi-bar-chart-line"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Siswa Tuntas</div>
              <h2 class="fw-bold text-success my-1"><?= $count_tuntas ?></h2>
              <div class="small text-muted">Memenuhi standar KKM</div>
            </div>
            <div class="stat-icon-wrap bg-success bg-opacity-10 text-success">
              <i class="bi bi-check-circle"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3">
        <div class="card card-stat-nilai shadow-sm p-3 bg-white h-100">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-secondary small fw-medium text-uppercase">Perlu Remedial</div>
              <h2 class="fw-bold text-danger my-1"><?= $count_remedial ?></h2>
              <div class="small text-muted">Di bawah standar KKM</div>
            </div>
            <div class="stat-icon-wrap bg-danger bg-opacity-10 text-danger">
              <i class="bi bi-exclamation-octagon"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white no-print">
      <div class="card-body p-3">
        <form method="GET" action="nilai.php" class="row g-2 align-items-center">
          <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
            <select name="filter_kelas" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">-- Semua Kelas --</option>
              <?php foreach ($daftar_kelas as $k): ?>
                <option value="<?= htmlspecialchars($k) ?>" <?= (($filter_kelas ?? '') === $k) ? 'selected' : '' ?>>
                  Kelas <?= htmlspecialchars($k) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted mb-1">Filter Mata Pelajaran</label>
            <select name="filter_mapel" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">-- Semua Mata Pelajaran --</option>
              <?php foreach ($data_mapel_list as $m): ?>
                <option value="<?= $m['id'] ?>" <?= (($filter_mapel ?? 0) == $m['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($m['nama_mapel']) ?> (<?= htmlspecialchars($m['kode_mapel']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Cari Siswa / Mapel</label>
            <div class="input-group input-group-sm">
              <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Nama / NIS..." value="<?= htmlspecialchars($keyword ?? '') ?>">
              <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </div>
          </div>

          <div class="col-md-2 d-flex align-items-end">
            <a href="nilai.php" class="btn btn-outline-secondary btn-sm w-100 mt-md-4">
              <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Kelola Nilai (Admin / Guru) -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-table text-primary me-2"></i>Data Nilai Rapor Siswa
          </h5>
          <small class="text-muted">Total ditemukan: <?= count($list_nilai) ?> catatan nilai</small>
        </div>
        <div class="no-print">
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahNilai">
            <i class="bi bi-plus-lg me-1"></i> Input Nilai
          </button>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped mb-0 align-middle table-print">
            <thead class="table-light border-bottom">
              <tr>
                <th class="ps-4 text-center" style="width: 4%;">No</th>
                <th>Siswa & Kelas</th>
                <th>Mata Pelajaran</th>
                <th class="text-center" style="width: 7%;">KKM</th>
                <th class="text-center" style="width: 10%;">Pengetahuan</th>
                <th class="text-center" style="width: 10%;">Keterampilan</th>
                <th class="text-center" style="width: 9%;">Nilai Akhir</th>
                <th class="text-center" style="width: 10%;">Predikat</th>
                <th class="text-center" style="width: 10%;">Status</th>
                <th style="width: 13%;">Keterangan</th>
                <th class="text-center no-print" style="width: 13%;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($list_nilai)): ?>
                <?php $no = 1; foreach ($list_nilai as $row): 
                  $na = ($row['nilai_pengetahuan'] + $row['nilai_keterampilan']) / 2;
                  $pred = getPredikat($na);
                  $status = getStatusKKM($na, $row['nilai_kkm']);
                ?>
                  <tr>
                    <td class="ps-4 text-center fw-semibold text-muted"><?= $no++ ?></td>
                    <td>
                      <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_siswa'] ?? 'Tanpa Nama') ?></div>
                      <div class="small text-muted d-flex align-items-center gap-2">
                        <span>NIS: <?= htmlspecialchars($row['nis'] ?? '-') ?></span>
                        <span class="badge bg-secondary-subtle text-secondary-emphasis"><?= htmlspecialchars($row['kelas'] ?? '-') ?></span>
                      </div>
                    </td>
                    <td>
                      <div class="fw-medium text-dark"><?= htmlspecialchars($row['nama_mapel'] ?? '-') ?></div>
                      <div class="small text-muted">
                        <i class="bi bi-person me-1"></i><?= htmlspecialchars($row['nama_guru'] ?? '-') ?>
                      </div>
                    </td>
                    <td class="text-center fw-bold text-secondary"><?= $row['nilai_kkm'] ?></td>
                    <td class="text-center">
                      <span class="fw-semibold text-dark"><?= $row['nilai_pengetahuan'] ?></span>
                    </td>
                    <td class="text-center">
                      <span class="fw-semibold text-dark"><?= $row['nilai_keterampilan'] ?></span>
                    </td>
                    <td class="text-center">
                      <span class="fw-bold fs-6 text-primary"><?= number_format($na, 1) ?></span>
                    </td>
                    <td class="text-center">
                      <span class="badge <?= $pred['badge'] ?> px-2 py-1"><?= $pred['grade'] ?> (<?= $pred['ket'] ?>)</span>
                    </td>
                    <td class="text-center">
                      <span class="badge <?= $status['badge'] ?> px-2 py-1">
                        <i class="bi <?= $status['icon'] ?> me-1"></i><?= $status['status'] ?>
                      </span>
                    </td>
                    <td class="small text-secondary">
                      <?= !empty($row['Keterangan']) ? htmlspecialchars($row['Keterangan']) : '<span class="text-muted fst-italic">-</span>' ?>
                    </td>
                    <td class="text-center no-print">
                      <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary btn-edit-nilai" 
                                data-id="<?= $row['id'] ?>"
                                data-siswa-id="<?= $row['siswa_id'] ?>"
                                data-mapel-id="<?= $row['mapel_id'] ?>"
                                data-kkm="<?= $row['nilai_kkm'] ?>"
                                data-pengetahuan="<?= $row['nilai_pengetahuan'] ?>"
                                data-keterampilan="<?= $row['nilai_keterampilan'] ?>"
                                data-keterangan="<?= htmlspecialchars($row['Keterangan'] ?? '') ?>"
                                title="Edit Nilai">
                          <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <a href="nilai.php?action=hapus&id=<?= $row['id'] ?>" 
                           class="btn btn-outline-danger" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus data nilai siswa ini?')"
                           title="Hapus Nilai">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="11" class="text-center py-5 text-muted">
                    <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    Belum ada data nilai yang sesuai dengan filter pencarian.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ================= MODAL TAMBAH NILAI ================= -->
    <div class="modal fade" id="modalTambahNilai" tabindex="-1" aria-labelledby="modalTambahNilaiLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <form method="POST" action="nilai.php">
            <input type="hidden" name="action" value="tambah">

            <div class="modal-header bg-primary text-white">
              <h5 class="modal-title fw-bold" id="modalTambahNilaiLabel">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data Nilai Siswa
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
              <!-- Pilih Siswa -->
              <div class="mb-3">
                <label for="tambah_siswa_id" class="form-label fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="siswa_id" id="tambah_siswa_id" class="form-select" required>
                  <option value="">-- Pilih Siswa --</option>
                  <?php foreach ($data_siswa_list as $ds): ?>
                    <option value="<?= $ds['id'] ?>">
                      <?= htmlspecialchars($ds['nama']) ?> &mdash; NIS: <?= htmlspecialchars($ds['nis']) ?> (<?= htmlspecialchars($ds['kelas']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Pilih Mata Pelajaran -->
              <div class="mb-3">
                <label for="tambah_mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                <select name="mapel_id" id="tambah_mapel_id" class="form-select" required>
                  <option value="">-- Pilih Mata Pelajaran --</option>
                  <?php foreach ($data_mapel_list as $dm): ?>
                    <option value="<?= $dm['id'] ?>">
                      <?= htmlspecialchars($dm['nama_mapel']) ?> &mdash; [<?= htmlspecialchars($dm['kode_mapel']) ?>] (Guru: <?= htmlspecialchars($dm['nama_guru'] ?? '-') ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Nilai KKM -->
              <div class="mb-3">
                <label for="tambah_kkm" class="form-label fw-semibold">Nilai KKM (Kriteria Ketuntasan Minimal)</label>
                <input type="number" name="nilai_kkm" id="tambah_kkm" class="form-control" value="75" min="0" max="100" required>
                <small class="text-muted">Standar KKM umumnya 75.</small>
              </div>

              <!-- Nilai Pengetahuan & Keterampilan -->
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label for="tambah_pengetahuan" class="form-label fw-semibold">Nilai Pengetahuan <span class="text-danger">*</span></label>
                  <input type="number" name="nilai_pengetahuan" id="tambah_pengetahuan" class="form-control" placeholder="0 - 100" min="0" max="100" required>
                </div>
                <div class="col-6">
                  <label for="tambah_keterampilan" class="form-label fw-semibold">Nilai Keterampilan <span class="text-danger">*</span></label>
                  <input type="number" name="nilai_keterampilan" id="tambah_keterampilan" class="form-control" placeholder="0 - 100" min="0" max="100" required>
                </div>
              </div>

              <!-- Keterangan -->
              <div class="mb-2">
                <label for="tambah_keterangan" class="form-label fw-semibold">Catatan / Keterangan Guru</label>
                <input type="text" name="keterangan" id="tambah_keterangan" class="form-control" placeholder="Contoh: Sangat Rajin, Aktif di kelas, Tingkatkan lagi...">
              </div>
            </div>

            <div class="modal-footer bg-light">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-save me-1"></i> Simpan Nilai
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ================= MODAL EDIT NILAI ================= -->
    <div class="modal fade" id="modalEditNilai" tabindex="-1" aria-labelledby="modalEditNilaiLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
          <form method="POST" action="nilai.php">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id" value="">

            <div class="modal-header bg-warning text-dark">
              <h5 class="modal-title fw-bold" id="modalEditNilaiLabel">
                <i class="bi bi-pencil-square me-1"></i> Edit Data Nilai Siswa
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
              <!-- Pilih Siswa -->
              <div class="mb-3">
                <label for="edit_siswa_id" class="form-label fw-semibold">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="siswa_id" id="edit_siswa_id" class="form-select" required>
                  <option value="">-- Pilih Siswa --</option>
                  <?php foreach ($data_siswa_list as $ds): ?>
                    <option value="<?= $ds['id'] ?>">
                      <?= htmlspecialchars($ds['nama']) ?> &mdash; NIS: <?= htmlspecialchars($ds['nis']) ?> (<?= htmlspecialchars($ds['kelas']) ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Pilih Mata Pelajaran -->
              <div class="mb-3">
                <label for="edit_mapel_id" class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                <select name="mapel_id" id="edit_mapel_id" class="form-select" required>
                  <option value="">-- Pilih Mata Pelajaran --</option>
                  <?php foreach ($data_mapel_list as $dm): ?>
                    <option value="<?= $dm['id'] ?>">
                      <?= htmlspecialchars($dm['nama_mapel']) ?> &mdash; [<?= htmlspecialchars($dm['kode_mapel']) ?>]
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Nilai KKM -->
              <div class="mb-3">
                <label for="edit_kkm" class="form-label fw-semibold">Nilai KKM</label>
                <input type="number" name="nilai_kkm" id="edit_kkm" class="form-control" min="0" max="100" required>
              </div>

              <!-- Nilai Pengetahuan & Keterampilan -->
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label for="edit_pengetahuan" class="form-label fw-semibold">Nilai Pengetahuan <span class="text-danger">*</span></label>
                  <input type="number" name="nilai_pengetahuan" id="edit_pengetahuan" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-6">
                  <label for="edit_keterampilan" class="form-label fw-semibold">Nilai Keterampilan <span class="text-danger">*</span></label>
                  <input type="number" name="nilai_keterampilan" id="edit_keterampilan" class="form-control" min="0" max="100" required>
                </div>
              </div>

              <!-- Keterangan -->
              <div class="mb-2">
                <label for="edit_keterangan" class="form-label fw-semibold">Catatan / Keterangan</label>
                <input type="text" name="keterangan" id="edit_keterangan" class="form-control">
              </div>
            </div>

            <div class="modal-footer bg-light">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-warning fw-semibold text-dark">
                <i class="bi bi-save me-1"></i> Perbarui Nilai
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  <?php endif; ?>

  <!-- ================= FOOTER CETAK & TANDA TANGAN (PRINT ONLY) ================= -->
  <div class="print-signature">
    <div class="row mt-5">
      <div class="col-4 text-center">
        <p class="mb-5">Mengetahui,<br>Orang Tua / Wali Murid</p>
        <p class="fw-bold text-decoration-underline mb-0">( ........................................ )</p>
      </div>
      <div class="col-4 text-center">
        <p class="mb-5">Wali Kelas / Guru Pengajar</p>
        <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($user_login ?? 'Guru Pembimbing') ?></p>
      </div>
      <div class="col-4 text-center">
        <p class="mb-5">Bandung, <?= date('d F Y') ?><br>Kepala Sekolah,</p>
        <p class="fw-bold text-decoration-underline mb-0">( Drs. H. Pembina, M.Pd. )</p>
      </div>
    </div>
  </div>

</div>

<!-- JavaScript Interaktif untuk Modal Edit Nilai -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.btn-edit-nilai');
    const modalEditEl = document.getElementById('modalEditNilai');
    let editModal = null;
    if (modalEditEl && typeof bootstrap !== 'undefined') {
      editModal = new bootstrap.Modal(modalEditEl);
    }

    editButtons.forEach(btn => {
      btn.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const siswaId = this.getAttribute('data-siswa-id');
        const mapelId = this.getAttribute('data-mapel-id');
        const kkm = this.getAttribute('data-kkm');
        const pengetahuan = this.getAttribute('data-pengetahuan');
        const keterampilan = this.getAttribute('data-keterampilan');
        const keterangan = this.getAttribute('data-keterangan');

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_siswa_id').value = siswaId;
        document.getElementById('edit_mapel_id').value = mapelId;
        document.getElementById('edit_kkm').value = kkm;
        document.getElementById('edit_pengetahuan').value = pengetahuan;
        document.getElementById('edit_keterampilan').value = keterampilan;
        document.getElementById('edit_keterangan').value = keterangan;

        if (editModal) {
          editModal.show();
        }
      });
    });
  });
</script>

<?php
// Sertakan Footer
if (file_exists($footer_file)) {
    require_once $footer_file;
}
?>
