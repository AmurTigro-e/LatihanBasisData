<?php

$page_title = "Tambah Data KRS";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$mhs_query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
$mk_query  = mysqli_query($koneksi, "SELECT * FROM mata_kuliah");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim          = $_POST['nim'];
    $kode_mk      = $_POST['kode_mk'];
    $semester     = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];

    $query = mysqli_query($koneksi, "INSERT INTO krs (nim, kode_mk, semester, tahun_ajaran) VALUES ('$nim', '$kode_mk', '$semester', '$tahun_ajaran')");

    if ($query) {
        catat_log($koneksi, 'Tambah', 'krs', "Menambahkan KRS NIM=$nim, MK=$kode_mk");
        echo "<script>alert('Data berhasil ditambahkan');window.location='krs.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Tambah Data KRS</h2>
            <a href="krs.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">Mahasiswa</label>
                <select name="nim" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php while($m = mysqli_fetch_assoc($mhs_query)): ?>
                    <option value="<?= $m['nim']; ?>"><?= $m['nim']; ?> - <?= $m['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mata Kuliah</label>
                <select name="kode_mk" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php while($mk = mysqli_fetch_assoc($mk_query)): ?>
                    <option value="<?= $mk['kode_mk']; ?>"><?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control" placeholder="Contoh: 3" min="1" max="14" required>
            </div>

            <div class="form-group">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2025" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
