<?php

$page_title = "Data Mata Kuliah";

require_once '../koneksi.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$query = mysqli_query($koneksi, "SELECT mk.*, d.nama_dosen FROM mata_kuliah mk LEFT JOIN dosen d ON mk.nidn = d.nidn");

if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data Mata Kuliah</h2>

            <?php if ($_SESSION['role'] === 'Admin') { ?>
            <a href="tambah_mata_kuliah.php" class="btn btn-primary">
                Tambah Data
            </a>
            <?php } ?>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengajar</th>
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
                        <td><?= $row['kode_mk']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['sks']; ?></td>
                        <td><?= $row['nama_dosen'] ?: $row['nidn']; ?></td>
                        <td>
                            <?php if ($_SESSION['role'] === 'Admin') { ?>
                            <a href="edit_mata_kuliah.php?kode_mk=<?= $row['kode_mk']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>

                            <a href="hapus_mata_kuliah.php?kode_mk=<?= $row['kode_mk']; ?>"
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
