<?php

$page_title = "Data Mahasiswa";

require_once '../koneksi.php';
require_once '../layouts/header.php';
require_once '../layouts/sidebar.php';
require_once '../layouts/topbar.php';

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

if (!$query) {
    die("Error: Tabel 'mahasiswa' belum ada. (" . mysqli_error($koneksi) . ")");
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Data Mahasiswa</h2>

            <?php if ($_SESSION['role'] === 'Admin') { ?>
            <a href="tambah_mahasiswa.php" class="btn btn-primary">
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
                        <th>Jurusan</th>
                        <th>Alamat</th>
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
                        <td><?= $row['jurusan']; ?></td>
                        <td><?= $row['alamat']; ?></td>
                        <td>
                            <?php if ($_SESSION['role'] === 'Admin') { ?>
                            <a href="edit_mahasiswa.php?nim=<?= $row['nim']; ?>"
                               class="btn-action btn-edit">
                               Edit
                            </a>

                            <a href="hapus_mahasiswa.php?nim=<?= $row['nim']; ?>"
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
