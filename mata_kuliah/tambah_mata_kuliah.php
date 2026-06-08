<?php

$page_title = "Tambah Data Mata Kuliah";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$dosen_query = mysqli_query($koneksi, "SELECT * FROM dosen");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks     = $_POST['sks'];
    $nidn    = $_POST['nidn'];

    $query = mysqli_query($koneksi, "INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, nidn) VALUES ('$kode_mk', '$nama_mk', '$sks', '$nidn')");

    if ($query) {
        catat_log($koneksi, 'Tambah', 'mata_kuliah', "Menambahkan MK Kode=$kode_mk, Nama=$nama_mk");
        echo "<script>alert('Data berhasil ditambahkan');window.location='mata_kuliah.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Tambah Data Mata Kuliah</h2>
            <a href="mata_kuliah.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">Kode MK</label>
                <input type="text" name="kode_mk" class="form-control" placeholder="Contoh: MK01" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" class="form-control" placeholder="Masukkan nama mata kuliah" required>
            </div>

            <div class="form-group">
                <label class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control" placeholder="Contoh: 3" min="1" max="6" required>
            </div>

            <div class="form-group">
                <label class="form-label">Dosen Pengajar</label>
                <select name="nidn" class="form-control" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php while($d = mysqli_fetch_assoc($dosen_query)): ?>
                    <option value="<?= $d['nidn']; ?>"><?= $d['nidn']; ?> - <?= $d['nama_dosen']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
