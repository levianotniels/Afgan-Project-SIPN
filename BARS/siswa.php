<?php require "navbar.php" ?>

<div class="container my-4">
    <h2>Form Data Siswa</h2>
    <form class="row g-3" method="POST" action="siswa.php">
        <div class="col-md-6">
            <label for="inputNis" class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control" id="inputNis" placeholder="Masukan NIS Anda">
        </div>
        <div class="col-md-6">
            <label for="inputNama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" id="inputNama" placeholder="Masukan Nama Anda">
        </div>
        <div class="col-md-6">
            <label for="inputKelas" class="form-label">Kelas Siswa</label>
            <input type="text" name="kelas" class="form-control" id="inputKelas" placeholder="Masukan Kelas Anda">
        </div>
        <div class="col-md-6">
            <label class="form-label">Jenis Kelamin</label> 
            <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-Laki" id="jenisLaki">
                <label class="form-check-label" for="jenisLaki">Laki-Laki</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" id="jenisPerempuan">
                <label class="form-check-label" for="jenisPerempuan">Perempuan</label>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <button type="reset" class="btn btn-danger">Kembali</button>
        </div>
    </form>
</div>

<h1>Output Dari Form</h1>
<?php

    $nis           = $_POST["nis"];
    $nama          = $_POST["nama"];
    $kelas         = $_POST["kelas"];
    $jenis_kelamin = $_POST["jenis_kelamin"];

    echo "NIS = " . $nis . "<br>";
    echo "Nama = " . $nama . "<br>";
    echo "Kelas = " . $kelas . "<br>";
    echo "Jenis Kelamin = " . $jenis_kelamin . "<br>";
?>

<?php require "rooter.php" ?>