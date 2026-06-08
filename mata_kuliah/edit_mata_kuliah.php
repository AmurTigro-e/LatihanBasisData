<?php

$page_title = "Edit Data Mata Kuliah";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$kode_mk = $_GET['kode_mk'] ?? '';

if (!$kode_mk) {
    echo "<script>alert('Kode MK tidak valid');window.location='mata_kuliah.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE kode_mk='$kode_mk'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='mata_kuliah.php';</script>";
    exit;
}

$dosen_query = mysqli_query($koneksi, "SELECT * FROM dosen");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_mk = $_POST['nama_mk'];
    $sks     = $_POST['sks'];
    $nidn    = $_POST['nidn'];

    $update = mysqli_query($koneksi, "UPDATE mata_kuliah SET nama_mk='$nama_mk', sks='$sks', nidn='$nidn' WHERE kode_mk='$kode_mk'");

    if ($update) {
        catat_log($koneksi, 'Edit', 'mata_kuliah', "Mengedit MK Kode=$kode_mk");
        echo "<script>alert('Data berhasil diupdate');window.location='mata_kuliah.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Edit Data Mata Kuliah</h2>
            <a href="mata_kuliah.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">Kode MK</label>
                <input type="text" class="form-control" value="<?= $row['kode_mk']; ?>" readonly style="background:#f1f5f9;cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" class="form-control" value="<?= $row['nama_mk']; ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control" value="<?= $row['sks']; ?>" min="1" max="6" required>
            </div>

            <div class="form-group">
                <label class="form-label">Dosen Pengajar</label>
                <select name="nidn" class="form-control" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php while($d = mysqli_fetch_assoc($dosen_query)): ?>
                    <option value="<?= $d['nidn']; ?>" <?= $d['nidn'] == $row['nidn'] ? 'selected' : ''; ?>>
                        <?= $d['nidn']; ?> - <?= $d['nama_dosen']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
