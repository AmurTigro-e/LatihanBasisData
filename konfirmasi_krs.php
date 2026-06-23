<?php

$page_title = "Konfirmasi KRS";

require_once 'koneksi.php';
require_once 'functions.php';
require_once 'layouts/header.php';
if ($_SESSION['role'] !== 'Dosen') { echo "<script>alert('Akses ditolak');window.location='dashboard.php';</script>"; exit; }
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

// Proses approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_krs'])) {
    $id_krs = $_POST['id_krs'];
    $action = $_POST['action']; // 'setujui' or 'tolak'
    $status = ($action === 'setujui') ? 'disetujui' : 'ditolak';

    $update = mysqli_query($koneksi, "UPDATE krs SET status='$status', approved_by='" . $_SESSION['nidn'] . "' WHERE id_krs='$id_krs'");
    if ($update) {
        catat_log($koneksi, 'Konfirmasi', 'krs', "$status KRS ID=$id_krs oleh " . $_SESSION['nama']);
        echo "<script>alert('KRS berhasil di-$status');window.location='konfirmasi_krs.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($koneksi) . "');</script>";
    }
}

// Ambil KRS pending untuk matkul yang diajar dosen ini
$query = mysqli_query($koneksi, "SELECT krs.*, m.nama, mk.nama_mk, mk.sks FROM krs JOIN mahasiswa m ON krs.nim = m.nim JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk WHERE mk.nidn = '" . $_SESSION['nidn'] . "' AND krs.status = 'pending' ORDER BY krs.id_krs DESC");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

    <div class="card">
        <h2 class="card-title">Konfirmasi Pengajuan KRS</h2>
        <p style="color:var(--text-muted);font-size:14px;">Daftar KRS yang menunggu persetujuan untuk mata kuliah yang Anda ajar.</p>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID KRS</th>
                        <th>NIM</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) == 0): ?>
                    <tr><td colspan="9" style="text-align:center;color:var(--text-muted);">Tidak ada pengajuan KRS yang menunggu.</td></tr>
                    <?php else: ?>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['id_krs']; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['sks']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td><?= $row['tahun_ajaran']; ?></td>
                        <td>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="id_krs" value="<?= $row['id_krs']; ?>">
                                <button type="submit" name="action" value="setujui" class="btn-action btn-edit" onclick="return confirm('Setujui KRS ini?')" style="background:#059669!important;">Setujui</button>
                                <button type="submit" name="action" value="tolak" class="btn-action btn-delete" onclick="return confirm('Tolak KRS ini?')">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php require_once 'layouts/footer.php';?>
