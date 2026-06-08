<?php

$page_title = "Edit Data Nilai";

require_once '../koneksi.php';
require_once '../functions.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$id_nilai = $_GET['id_nilai'] ?? '';

if (!$id_nilai) {
    echo "<script>alert('ID Nilai tidak valid');window.location='nilai.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_nilai='$id_nilai'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<script>alert('Data tidak ditemukan');window.location='nilai.php';</script>";
    exit;
}

$krs_query = mysqli_query($koneksi, "SELECT krs.*, m.nama, mk.nama_mk FROM krs JOIN mahasiswa m ON krs.nim = m.nim JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_krs      = $_POST['id_krs'];
    $nilai_angka = $_POST['nilai_angka'];

    if ($nilai_angka >= 85) $nilai_huruf = 'A';
    elseif ($nilai_angka >= 70) $nilai_huruf = 'B';
    elseif ($nilai_angka >= 60) $nilai_huruf = 'C';
    elseif ($nilai_angka >= 50) $nilai_huruf = 'D';
    else $nilai_huruf = 'E';

    $update = mysqli_query($koneksi, "UPDATE nilai SET id_krs='$id_krs', nilai_angka='$nilai_angka', nilai_huruf='$nilai_huruf' WHERE id_nilai='$id_nilai'");

    if ($update) {
        catat_log($koneksi, 'Edit', 'nilai', "Mengedit nilai ID=$id_nilai");
        echo "<script>alert('Data berhasil diupdate');window.location='nilai.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Edit Data Nilai</h2>
            <a href="nilai.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <div class="form-group">
                <label class="form-label">KRS (Mahasiswa - Mata Kuliah)</label>
                <select name="id_krs" class="form-control" required>
                    <option value="">-- Pilih KRS --</option>
                    <?php while($k = mysqli_fetch_assoc($krs_query)): ?>
                    <option value="<?= $k['id_krs']; ?>" <?= $k['id_krs'] == $row['id_krs'] ? 'selected' : ''; ?>>
                        <?= $k['nim']; ?> - <?= $k['nama']; ?> (<?= $k['nama_mk']; ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Nilai Angka</label>
                <input type="number" name="nilai_angka" class="form-control" value="<?= $row['nilai_angka']; ?>" min="0" max="100" step="0.5" required>
                <small style="color:var(--text-muted);margin-top:4px;">Nilai huruf akan dihitung otomatis</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
