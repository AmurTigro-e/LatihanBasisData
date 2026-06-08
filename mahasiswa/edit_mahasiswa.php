<?php

$page_title = "Edit Data Mahasiswa";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$nim = $_GET['nim'] ?? '';

if (!$nim) {
    echo "<script>alert('NIM tidak valid');window.location='mahasiswa.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='mahasiswa.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $jurusan = $_POST['jurusan'];

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', alamat='$alamat', jurusan='$jurusan' WHERE nim='$nim'");

    if ($update) {
        catat_log($koneksi, 'Edit', 'mahasiswa', "Mengedit mahasiswa NIM=$nim");
        echo "<script>alert('Data berhasil diupdate');window.location='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Edit Data Mahasiswa</h2>
            <a href="mahasiswa.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" class="form-control" value="<?= $row['nim']; ?>" readonly style="background:#f1f5f9;cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?= $row['alamat']; ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" value="<?= $row['jurusan']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
