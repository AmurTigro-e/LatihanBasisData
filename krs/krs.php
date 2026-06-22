<?php

$page_title = "Data KRS";

require_once '../koneksi.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$query = mysqli_query($koneksi, "SELECT krs.*, m.nama, mk.nama_mk FROM krs JOIN mahasiswa m ON krs.nim = m.nim JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data KRS</h2>

            <?php if ($_SESSION['role'] === 'Admin') { ?>
            <a href="tambah_krs.php" class="btn btn-primary">
                Tambah Data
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
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>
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
                        <td><?= $row['id_krs']; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td><?= $row['tahun_ajaran']; ?></td>
                        <td>
                            <?php if ($_SESSION['role'] === 'Admin') { ?>
                            <a href="edit_krs.php?id_krs=<?= $row['id_krs']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>

                            <a href="hapus_krs.php?id_krs=<?= $row['id_krs']; ?>"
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
