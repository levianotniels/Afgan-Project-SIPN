<?php require "navbar.php" ?>

<?php
$username = "root";
$password = "";
$hostname = "localhost";
$database = "pak_gugun";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if ($koneksi) {
    $query = "SELECT * FROM mapel ORDER BY id ASC";
    $result = mysqli_query($koneksi, $query);
    $total_mapel = mysqli_num_rows($result);
} else {
    $total_mapel = 0;
}
?>

<div class="container my-4">
    <h2>Data Mata Pelajaran</h2>
    <hr>

    <a href="siswa.php" class="btn btn-dark mb-3">+ Tambah Mapel</a>
    <?php if ($koneksi && $total_mapel > 0): ?>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Kode Mapel</th>
                <th>Nama Mapel</th>
            </tr>
        </thead>
        <tbody>
            <?php

            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['kode_mapel']) ?></td>
                <td><?= htmlspecialchars($row['nama_mapel']) ?></td>
            </tr>
            <?php

            endwhile;
            ?>
        </tbody>
    </table>
    <p>Total: <strong><?= $total_mapel ?></strong> mapel</p>

    <?php elseif (!$koneksi): ?>
    <div class="alert alert-danger">
        <strong>Koneksi database gagal!</strong> Pastikan MySQL/XAMPP sudah berjalan.
    </div>

    <?php else: ?>
    <div class="alert alert-warning">
        <strong>Belum ada data mapel.</strong> Klik tombol "Tambah Mapel" untuk menambahkan data.
    </div>
    <?php endif; ?>
</div>

<?php
if ($koneksi) {
    mysqli_close($koneksi);
}
?>

<?php require "rooter.php" ?>
