<?php

$page_title = "Tambah Data Dosen";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nidn       = $_POST['nidn'];
    $nama_dosen = $_POST['nama_dosen'];
    $keahlian   = $_POST['keahlian'];

    $query = mysqli_query($koneksi, "INSERT INTO dosen (nidn, nama_dosen, keahlian) VALUES ('$nidn', '$nama_dosen', '$keahlian')");

    if ($query) {
        catat_log($koneksi, 'Tambah', 'dosen', "Menambahkan dosen NIDN=$nidn, Nama=$nama_dosen");
        echo "<script>alert('Data berhasil ditambahkan');window.location='dosen.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Tambah Data Dosen</h2>
            <a href="dosen.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">NIDN</label>
                <input type="text" name="nidn" class="form-control" placeholder="Contoh: D001" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Dosen</label>
                <input type="text" name="nama_dosen" class="form-control" placeholder="Masukkan nama dosen" required>
            </div>

            <div class="form-group">
                <label class="form-label">Keahlian</label>
                <input type="text" name="keahlian" class="form-control" placeholder="Contoh: Database, Jaringan" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
