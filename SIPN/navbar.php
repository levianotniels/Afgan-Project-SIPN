<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_login_nav = $_SESSION['user']['username'] ?? ($_SESSION['username'] ?? null);
$role_login_nav = $_SESSION['user']['role'] ?? ($_SESSION['role'] ?? null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIPN - Sistem Informasi Pengelolaan Nilai</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    body {
      background-color: #f8fafc;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .main-content {
      flex: 1 0 auto;
    }
    .navbar-brand {
      font-weight: 700;
      letter-spacing: -0.5px;
    }
    .nav-link.active {
      font-weight: 600;
      color: #0d6efd !important;
    }
  </style>
</head>
<body class="bg-light">

  <header class="bg-white border-bottom shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light py-2">
      <div class="container-xl">
        <!-- Brand / Logo -->
        <a class="navbar-brand text-primary d-flex align-items-center gap-2" href="index.php">
          <i class="bi bi-mortarboard-fill fs-4"></i>
          <span>SIPN</span>
        </a>

        <!-- Hamburger Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link text-secondary" href="index.php">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary" href="tabel_users.php">
                <i class="bi bi-people me-1"></i> Users
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary" href="tabel_siswa.php">
                <i class="bi bi-person-video3 me-1"></i> Siswa
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary" href="tabel_guru.php">
                <i class="bi bi-person-workspace me-1"></i> Guru
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary" href="tabel_mapel.php">
                <i class="bi bi-journal-bookmark me-1"></i> Mapel
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-secondary fw-semibold" href="nilai.php">
                <i class="bi bi-award-fill me-1 text-warning"></i> Nilai
              </a>
            </li>

            <!-- Dropdown Formulir Tambah -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-secondary" href="#" id="dropdownForm" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-plus-circle me-1"></i> Form Input
              </a>
              <ul class="dropdown-menu shadow-sm border-0" aria-labelledby="dropdownForm">
                <li><a class="dropdown-item" href="form1.php"><i class="bi bi-shield-plus me-2 text-danger"></i>User Admin (form1)</a></li>
                <li><a class="dropdown-item" href="form2.php"><i class="bi bi-person-plus me-2 text-success"></i>Tambah Siswa (form2)</a></li>
                <li><a class="dropdown-item" href="form3.php"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Tambah User Dinamis (form3)</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="form4.php"><i class="bi bi-journal-plus me-2 text-info"></i>Tambah Mapel (form4)</a></li>
              </ul>
            </li>
          </ul>

          <!-- Kanan: Status Login / Tombol Aksi -->
          <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
            <?php if ($user_login_nav): ?>
              <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="bi bi-person-circle"></i>
                  <span><?= htmlspecialchars($user_login_nav) ?></span>
                  <span class="badge bg-primary text-uppercase" style="font-size: 0.65rem;"><?= htmlspecialchars($role_login_nav ?? 'user') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="userMenu">
                  <li><a class="dropdown-item" href="index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
              </div>
            <?php else: ?>
              <a class="btn btn-outline-primary btn-sm px-3" href="login.php">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
              </a>
              <a class="btn btn-primary btn-sm px-3" href="register.php">
                <i class="bi bi-person-plus me-1"></i> Register
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="main-content">