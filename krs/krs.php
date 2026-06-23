<?php

$page_title = "Data KRS";

require_once '../koneksi.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$role = $_SESSION['role'];
if ($role === 'Admin') {
    $condition = '';
} elseif ($role === 'Dosen') {
    $condition = "WHERE mk.nidn = '" . $_SESSION['nidn'] . "'";
} else {
    $condition = "WHERE krs.nim = '" . $_SESSION['nim'] . "'";
}
$query = mysqli_query($koneksi, "SELECT krs.*, m.nama, mk.nama_mk, d.nama_dosen FROM krs JOIN mahasiswa m ON krs.nim = m.nim JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk LEFT JOIN dosen d ON mk.nidn = d.nidn $condition ORDER BY krs.id_krs DESC");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data KRS</h2>

            <?php if ($role === 'Admin') { ?>
            <a href="tambah_krs.php" class="btn btn-primary">
                Tambah Data
            </a>
            <?php } elseif ($role === 'Siswa') { ?>
            <a href="tambah_krs.php" class="btn btn-primary">
                Ajukan KRS
            </a>
            <?php } ?>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID KRS</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>
                        <th>Status</th>
                        <?php if ($role === 'Admin') { ?>
                        <th>Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
                        $badge = match($row['status']) {
                            'disetujui' => 'style="color:#059669;background:#d1fae5;padding:2px 10px;border-radius:10px;font-size:12px;"',
                            'ditolak' => 'style="color:#dc2626;background:#fee2e2;padding:2px 10px;border-radius:10px;font-size:12px;"',
                            default => 'style="color:#d97706;background:#fef3c7;padding:2px 10px;border-radius:10px;font-size:12px;"'
                        };
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['id_krs']; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['nama_dosen']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td><?= $row['tahun_ajaran']; ?></td>
                        <td><span <?= $badge; ?>><?= ucfirst($row['status']); ?></span></td>
                        <?php if ($role === 'Admin') { ?>
                        <td>
                            <a href="edit_krs.php?id_krs=<?= $row['id_krs']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>
                            <a href="hapus_krs.php?id_krs=<?= $row['id_krs']; ?>"
                               class="btn-action btn-delete"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                               Hapus
                            </a>
                        </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

<?php require_once '../layouts/footer.php';?>
