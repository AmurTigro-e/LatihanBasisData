<?php

$page_title = "Data Nilai";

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
$query = mysqli_query($koneksi, "SELECT n.*, krs.nim, krs.kode_mk, krs.semester, krs.tahun_ajaran, m.nama, mk.nama_mk FROM nilai n JOIN krs ON n.id_krs = krs.id_krs JOIN mahasiswa m ON krs.nim = m.nim JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk $condition");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data Nilai</h2>

            <?php if ($role === 'Admin') { ?>
            <a href="tambah_nilai.php" class="btn btn-primary">
                Tambah Data
            </a>
            <?php } ?>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Mata Kuliah</th>
                        <th>Semester</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td><?= $row['nilai_angka']; ?></td>
                        <td><strong><?= $row['nilai_huruf']; ?></strong></td>
                        <td>
                            <?php if ($role === 'Admin') { ?>
                            <a href="edit_nilai.php?id_nilai=<?= $row['id_nilai']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>

                            <a href="hapus_nilai.php?id_nilai=<?= $row['id_nilai']; ?>"
                               class="btn-action btn-delete"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                               Hapus
                            </a>
                            <?php } else { ?>
                            <span class="text-muted">-</span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

<?php require_once '../layouts/footer.php';?>
