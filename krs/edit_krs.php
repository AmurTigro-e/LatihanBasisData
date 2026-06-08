<?php

$page_title = "Edit Data KRS";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$id_krs = $_GET['id_krs'] ?? '';

if (!$id_krs) {
    echo "<script>alert('ID KRS tidak valid');window.location='krs.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM krs WHERE id_krs='$id_krs'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='krs.php';</script>";
    exit;
}

$mhs_query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
$mk_query  = mysqli_query($koneksi, "SELECT * FROM mata_kuliah");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim          = $_POST['nim'];
    $kode_mk      = $_POST['kode_mk'];
    $semester     = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];

    $update = mysqli_query($koneksi, "UPDATE krs SET nim='$nim', kode_mk='$kode_mk', semester='$semester', tahun_ajaran='$tahun_ajaran' WHERE id_krs='$id_krs'");

    if ($update) {
        catat_log($koneksi, 'Edit', 'krs', "Mengedit KRS ID=$id_krs");
        echo "<script>alert('Data berhasil diupdate');window.location='krs.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Edit Data KRS</h2>
            <a href="krs.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">Mahasiswa</label>
                <select name="nim" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php while($m = mysqli_fetch_assoc($mhs_query)): ?>
                    <option value="<?= $m['nim']; ?>" <?= $m['nim'] == $row['nim'] ? 'selected' : ''; ?>>
                        <?= $m['nim']; ?> - <?= $m['nama']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mata Kuliah</label>
                <select name="kode_mk" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php while($mk = mysqli_fetch_assoc($mk_query)): ?>
                    <option value="<?= $mk['kode_mk']; ?>" <?= $mk['kode_mk'] == $row['kode_mk'] ? 'selected' : ''; ?>>
                        <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control" value="<?= $row['semester']; ?>" min="1" max="14" required>
            </div>

            <div class="form-group">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="<?= $row['tahun_ajaran']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
