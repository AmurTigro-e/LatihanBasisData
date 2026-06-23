<?php

session_start();

$page_title = ($_SESSION['role'] === 'Siswa') ? "Ajukan KRS" : "Tambah Data KRS";

require_once '../koneksi.php';
require_once '../functions.php';

$role = $_SESSION['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim          = ($role === 'Admin') ? $_POST['nim'] : $_SESSION['nim'];
    $kode_mk      = $_POST['kode_mk'];
    $semester     = $_POST['semester'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $status       = ($role === 'Admin') ? 'disetujui' : 'pending';
    $approved_by  = ($role === 'Admin') ? "'" . $_POST['approved_by'] . "'" : 'NULL';

    $query = mysqli_query($koneksi, "INSERT INTO krs (nim, kode_mk, semester, tahun_ajaran, status, approved_by) VALUES ('$nim', '$kode_mk', '$semester', '$tahun_ajaran', '$status', $approved_by)");

    if ($query) {
        catat_log($koneksi, 'Tambah', 'krs', "Menambahkan KRS NIM=$nim, MK=$kode_mk, Status=$status");
        header("Location: krs.php");
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

require_once '../layouts/header.php';
if ($role === 'Dosen') { echo "<script>alert('Akses ditolak');window.location='krs.php';</script>"; exit; }
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$mhs_query = ($role === 'Admin') ? mysqli_query($koneksi, "SELECT * FROM mahasiswa") : null;
$mk_query  = mysqli_query($koneksi, "SELECT mk.*, d.nama_dosen FROM mata_kuliah mk LEFT JOIN dosen d ON mk.nidn = d.nidn");
$dosen_query = mysqli_query($koneksi, "SELECT * FROM dosen");
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title"><?= ($role === 'Admin') ? 'Tambah Data' : 'Ajukan'; ?> KRS</h2>
            <a href="krs.php" class="btn btn-primary">Kembali</a>
        </div>

        <form method="post">
            <?php if ($role === 'Admin') { ?>
            <div class="form-group">
                <label class="form-label">Mahasiswa</label>
                <select name="nim" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php while($m = mysqli_fetch_assoc($mhs_query)): ?>
                    <option value="<?= $m['nim']; ?>"><?= $m['nim']; ?> - <?= $m['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php } else { ?>
            <div class="form-group">
                <label class="form-label">NIM</label>
                <input type="text" class="form-control" value="<?= $_SESSION['nim']; ?> - <?= $_SESSION['nama']; ?>" readonly style="background:#f1f5f9;cursor:not-allowed;">
            </div>
            <?php } ?>

            <div class="form-group">
                <label class="form-label">Mata Kuliah</label>
                <select name="kode_mk" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php while($mk = mysqli_fetch_assoc($mk_query)): ?>
                    <option value="<?= $mk['kode_mk']; ?>"><?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?> (<?= $mk['nama_dosen']; ?>)</option>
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

            <?php if ($role === 'Admin') { ?>
            <div class="form-group">
                <label class="form-label">Disetujui Oleh</label>
                <select name="approved_by" class="form-control">
                    <option value="">-- Pilih Dosen --</option>
                    <?php while($d = mysqli_fetch_assoc($dosen_query)): ?>
                    <option value="<?= $d['nidn']; ?>"><?= $d['nidn']; ?> - <?= $d['nama_dosen']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <?php } ?>

            <button type="submit" class="btn btn-primary"><?= ($role === 'Siswa') ? 'Ajukan KRS' : 'Simpan'; ?></button>
        </form>
    </div>

<?php require_once '../layouts/footer.php';?>
