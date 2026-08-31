<?php require "navbar.php" ?>

<?php
$username = "root";
$password = "";
$hostname = "localhost";
$database = "pak_gugun";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if ($koneksi) {
    $query = "SELECT users.*, 
                     COALESCE(siswa.nama, guru.nama) AS nama
              FROM users
              LEFT JOIN siswa ON users.id = siswa.user_id
              LEFT JOIN guru ON users.id = guru.user_id
              ORDER BY users.id ASC";
    $result = mysqli_query($koneksi, $query);
    $total_users = mysqli_num_rows($result);
} else {
    $total_users = 0;
}
?>

<div class="container my-4">
    <h2>Data Users</h2>
    <hr>

    <a href="siswa.php" class="btn btn-dark mb-3">+ Tambah Siswa/Guru</a>
    <?php if ($koneksi && $total_users > 0): ?>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Nama</th>
                <th>Password</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php

            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['username'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['password'] ?? '-') ?></td>
                <td><?= htmlspecialchars($row['role'] ?? '-') ?></td>
            </tr>
            <?php

            endwhile;
            ?>
        </tbody>
    </table>
    <p>Total: <strong><?= $total_users ?></strong> users</p>

    <?php elseif (!$koneksi): ?>
    <div class="alert alert-danger">
        <strong>Koneksi database gagal!</strong> Pastikan MySQL/XAMPP sudah berjalan.
    </div>

    <?php else: ?>
    <div class="alert alert-warning">
        <strong>Belum ada data users.</strong> Klik tombol "Tambah Siswa" untuk menambahkan data.
    </div>
    <?php endif; ?>
</div>

<?php
if ($koneksi) {
    mysqli_close($koneksi);
}
?>

<?php require "rooter.php" ?>