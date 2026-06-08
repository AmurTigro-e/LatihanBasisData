<?php

$page_title = "Tambah Data Mahasiswa";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $jurusan = $_POST['jurusan'];

    $query = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama, alamat, jurusan) VALUES ('$nim', '$nama', '$alamat', '$jurusan')");

    if ($query) {
        catat_log($koneksi, 'Tambah', 'mahasiswa', "Menambahkan mahasiswa NIM=$nim, Nama=$nama");
        echo "<script>alert('Data berhasil ditambahkan');window.location='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Tambah Data Mahasiswa</h2>
            <a href="mahasiswa.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" placeholder="Contoh: M001" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Masukkan alamat" required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" placeholder="Contoh: Informatika" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
