<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    header("Location: login.php?error=kosong");
    exit;
}

$username_safe = mysqli_real_escape_string($koneksi, $username);

// Cari user berdasarkan username
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users WHERE username = '$username_safe' LIMIT 1"
);

if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);

    // Cek password: password_verify atau fallback plain/md5 untuk data lama
    $is_valid = false;
    if (password_verify($password, $user['password'])) {
        $is_valid = true;
    } elseif ($password === $user['password'] || md5($password) === $user['password']) {
        // Upgrade password ke hash modern
        $is_valid = true;
        $new_hash = password_hash($password, PASSWORD_DEFAULT);
        $user_id = (int)$user['id'];
        mysqli_query($koneksi, "UPDATE users SET password = '$new_hash' WHERE id = $user_id");
    }

    if ($is_valid) {
        // Simpan data user ke session lengkap
        $_SESSION['login'] = true;
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];
        $_SESSION['id_user'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Masuk ke halaman utama (index.php)
        header("Location: index.php");
        exit;
    } else {
        // Password salah
        header("Location: login.php?error=gagal");
        exit;
    }
} else {
    // Username tidak ditemukan
    header("Location: login.php?error=gagal");
    exit;
}
?>