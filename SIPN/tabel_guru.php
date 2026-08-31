<?php require "navbar.php" ?>

<?php
$username = "root";
$password = "";
$hostname = "localhost";
$database = "pak_gugun";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if ($koneksi) {
    $query = "SELECT * FROM guru ORDER BY id ASC";
    $result = mysqli_query($koneksi, $query);
    $total_guru = mysqli_num_rows($result);
} else {
    $total_guru = 0;
}
?>

<div class="container my-4">
    <h2>Data Guru</h2>
    <hr>

    <a href="siswa.php" class="btn btn-dark mb-3">+ Tambah Guru</a>
    <?php if ($koneksi && $total_guru > 0): ?>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
            </tr>
        </thead>
        <tbody>
            <?php

            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nip']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
            </tr>
            <?php

            endwhile;
            ?>
        </tbody>
    </table>
    <p>Total: <strong><?= $total_guru ?></strong> guru</p>

    <?php elseif (!$koneksi): ?>
    <div class="alert alert-danger">
        <strong>Koneksi database gagal!</strong> Pastikan MySQL/XAMPP sudah berjalan.
    </div>

    <?php else: ?>
    <div class="alert alert-warning">
        <strong>Belum ada data guru.</strong> Klik tombol "Tambah Guru" untuk menambahkan data.
    </div>
    <?php endif; ?>
</div>

<?php
if ($koneksi) {
    mysqli_close($koneksi);
}
?>

<?php require "rooter.php" ?>
