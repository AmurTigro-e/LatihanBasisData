<?php

$page_title = "Data Dosen";

require_once '../koneksi.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$query = mysqli_query($koneksi, "SELECT * FROM dosen");

if (!$query) {
    die("Error: Tabel 'dosen' belum ada. Jalankan db.mysql terlebih dahulu. (" . mysqli_error($koneksi) . ")");
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data Dosen</h2>

            <?php if ($_SESSION['role'] === 'Admin') { ?>
            <a href="tambah_dosen.php" class="btn btn-primary">
                Tambah Data
            </a>
            <?php } ?>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Keahlian</th>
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
                        <td><?= $row['nidn']; ?></td>
                        <td><?= $row['nama_dosen']; ?></td>
                        <td><?= $row['keahlian']; ?></td>
                        <td>
                            <?php if ($_SESSION['role'] === 'Admin') { ?>
                            <a href="edit_dosen.php?nidn=<?= $row['nidn']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>

                            <a href="hapus_dosen.php?nidn=<?= $row['nidn']; ?>"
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
