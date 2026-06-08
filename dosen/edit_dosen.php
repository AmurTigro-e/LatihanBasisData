<?php

$page_title = "Edit Data Dosen";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$nidn = $_GET['nidn'] ?? '';

if (!$nidn) {
    echo "<script>alert('NIDN tidak valid');window.location='dosen.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM dosen WHERE nidn='$nidn'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='dosen.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_dosen = $_POST['nama_dosen'];
    $keahlian   = $_POST['keahlian'];

    $update = mysqli_query($koneksi, "UPDATE dosen SET nama_dosen='$nama_dosen', keahlian='$keahlian' WHERE nidn='$nidn'");

    if ($update) {
        catat_log($koneksi, 'Edit', 'dosen', "Mengedit dosen NIDN=$nidn");
        echo "<script>alert('Data berhasil diupdate');window.location='dosen.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Edit Data Dosen</h2>
            <a href="dosen.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">NIDN</label>
                <input type="text" class="form-control" value="<?= $row['nidn']; ?>" readonly style="background:#f1f5f9;cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label class="form-label">Nama Dosen</label>
                <input type="text" name="nama_dosen" class="form-control" value="<?= $row['nama_dosen']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Keahlian</label>
                <input type="text" name="keahlian" class="form-control" value="<?= $row['keahlian']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
