<?php require "navbar.php" ?>

<!-- Custom CSS untuk tabel yang lebih menarik -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        min-height: 100vh;
        color: #e0e0e0;
    }

    .navbar {
        background: rgba(15, 12, 41, 0.9) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .table-wrapper {
        max-width: 1100px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .page-header {
        text-align: center;
        margin-bottom: 35px;
        position: relative;
    }

    .page-header h2 {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #9ca3af;
        font-size: 0.95rem;
        font-weight: 300;
    }

    .page-header::after {
        content: '';
        display: block;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        margin: 15px auto 0;
        border-radius: 2px;
    }

    /* Stats Cards */
    .stats-row {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1;
        min-width: 140px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
    }

    .stat-card .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card .stat-label {
        font-size: 0.8rem;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
    }

    /* Table Card */
    .table-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        overflow: hidden;
        backdrop-filter: blur(20px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .table-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-card-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
        color: #f1f1f1;
    }

    .table-card-header .btn-add {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .table-card-header .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    /* Table Styles */
    .table-responsive {
        padding: 0;
    }

    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .data-table thead th {
        background: rgba(102, 126, 234, 0.15);
        color: #c4b5fd;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        padding: 14px 20px;
        border: none;
        white-space: nowrap;
    }

    .data-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    }

    .data-table tbody tr:hover {
        background: rgba(102, 126, 234, 0.08);
    }

    .data-table tbody td {
        padding: 14px 20px;
        font-size: 0.9rem;
        color: #d1d5db;
        border: none;
        vertical-align: middle;
    }

    .data-table tbody tr:last-child {
        border-bottom: none;
    }

    /* Row Number */
    .row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(102, 126, 234, 0.12);
        color: #667eea;
        font-weight: 600;
        font-size: 0.8rem;
    }

    /* Badge untuk Jenis Kelamin */
    .badge-laki {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .badge-perempuan {
        background: rgba(236, 72, 153, 0.15);
        color: #f472b6;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        border: 1px solid rgba(236, 72, 153, 0.2);
    }

    /* Action Buttons */
    .btn-action {
        border: none;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
    }

    .btn-edit {
        background: rgba(251, 191, 36, 0.12);
        color: #fbbf24;
    }

    .btn-edit:hover {
        background: rgba(251, 191, 36, 0.25);
        transform: scale(1.1);
    }

    .btn-delete {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }

    .btn-delete:hover {
        background: rgba(239, 68, 68, 0.25);
        transform: scale(1.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state svg {
        width: 80px;
        height: 80px;
        opacity: 0.3;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 0.95rem;
    }

    /* Footer */
    .table-footer {
        padding: 15px 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        color: #6b7280;
        font-size: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-in {
        animation: fadeInUp 0.5s ease forwards;
    }

    .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
    .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
    .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
    .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header h2 { font-size: 1.5rem; }
        .data-table thead th, .data-table tbody td { padding: 10px 12px; font-size: 0.8rem; }
        .stats-row { gap: 10px; }
        .stat-card { padding: 15px; }
        .stat-card .stat-number { font-size: 1.4rem; }
    }
</style>

<?php
// Koneksi ke database
$username = "root";
$password = "";
$hostname = "localhost";
$database = "pak_gugun";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

// Hitung statistik
$total_siswa = 0;
$total_laki = 0;
$total_perempuan = 0;
$total_kelas = 0;

if ($koneksi) {
    // Query untuk mengambil data siswa
    $query = "SELECT * FROM siswa ORDER BY nis ASC";
    $result = mysqli_query($koneksi, $query);
    $total_siswa = mysqli_num_rows($result);

    // Hitung laki-laki
    $q_laki = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'Laki-Laki'");
    $r_laki = mysqli_fetch_assoc($q_laki);
    $total_laki = $r_laki['total'];

    // Hitung perempuan
    $q_perempuan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa WHERE jenis_kelamin = 'Perempuan'");
    $r_perempuan = mysqli_fetch_assoc($q_perempuan);
    $total_perempuan = $r_perempuan['total'];

    // Hitung jumlah kelas unik
    $q_kelas = mysqli_query($koneksi, "SELECT COUNT(DISTINCT kelas) as total FROM siswa");
    $r_kelas = mysqli_fetch_assoc($q_kelas);
    $total_kelas = $r_kelas['total'];
}
?>

<div class="table-wrapper">

    <!-- Page Header -->
    <div class="page-header animate-in animate-delay-1">
        <h2>📊 Data Siswa</h2>
        <p>Sistem Informasi Pengelolaan Data Siswa</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-row">
        <div class="stat-card animate-in animate-delay-1">
            <div class="stat-number"><?= $total_siswa ?></div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card animate-in animate-delay-2">
            <div class="stat-number"><?= $total_laki ?></div>
            <div class="stat-label">Laki-Laki</div>
        </div>
        <div class="stat-card animate-in animate-delay-3">
            <div class="stat-number"><?= $total_perempuan ?></div>
            <div class="stat-label">Perempuan</div>
        </div>
        <div class="stat-card animate-in animate-delay-4">
            <div class="stat-number"><?= $total_kelas ?></div>
            <div class="stat-label">Total Kelas</div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card animate-in animate-delay-3">
        <div class="table-card-header">
            <h5>📋 Daftar Siswa</h5>
            <a href="siswa.php" class="btn-add">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Siswa
            </a>
        </div>

        <div class="table-responsive">
            <?php if ($koneksi && $total_siswa > 0): ?>
            <table class="data-table" id="tableSiswa">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><span class="row-number"><?= $no ?></span></td>
                        <td><strong><?= htmlspecialchars($row['nis']) ?></strong></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kelas']) ?></td>
                        <td>
                            <?php if ($row['jenis_kelamin'] == 'Laki-Laki'): ?>
                                <span class="badge-laki">👦 Laki-Laki</span>
                            <?php else: ?>
                                <span class="badge-perempuan">👧 Perempuan</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center">
                            <button class="btn-action btn-edit" title="Edit">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                            </button>
                            <button class="btn-action btn-delete" title="Hapus">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <?php
                    $no++;
                    endwhile;
                    ?>
                </tbody>
            </table>
            <?php elseif (!$koneksi): ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
                <p><strong>Koneksi database gagal!</strong><br>Pastikan MySQL/XAMPP sudah berjalan dan database <code>pak_gugun</code> sudah dibuat.</p>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="3" y1="9" x2="21" y2="9"></line>
                    <line x1="9" y1="21" x2="9" y2="9"></line>
                </svg>
                <p><strong>Belum ada data siswa.</strong><br>Klik tombol "Tambah Siswa" untuk menambahkan data baru.</p>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($total_siswa > 0): ?>
        <div class="table-footer">
            <span>Menampilkan <?= $total_siswa ?> data siswa</span>
            <span>Database: <strong>pak_gugun</strong></span>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php
// Tutup koneksi
if ($koneksi) {
    mysqli_close($koneksi);
}
?>

<?php require "rooter.php" ?>