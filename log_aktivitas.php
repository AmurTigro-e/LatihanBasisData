<?php

$page_title = "Log Aktivitas";

require_once 'koneksi.php';
require_once 'functions.php';
require_once 'layouts/header.php';
cek_admin();
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

$query = mysqli_query($koneksi, "SELECT * FROM log_aktivitas ORDER BY created_at DESC");

if (!$query) {
    die("Error: Tabel 'log_aktivitas' belum ada. Jalankan db.mysql terlebih dahulu. (" . mysqli_error($koneksi) . ")");
}
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Log Aktivitas</h2>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Tabel</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['created_at']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td>
                            <?php if ($row['aksi'] == 'Tambah'): ?>
                                <span style="color:var(--success);font-weight:600;">Tambah</span>
                            <?php elseif ($row['aksi'] == 'Edit'): ?>
                                <span style="color:var(--warning);font-weight:600;">Edit</span>
                            <?php elseif ($row['aksi'] == 'Hapus'): ?>
                                <span style="color:var(--danger);font-weight:600;">Hapus</span>
                            <?php else: ?>
                                <?= $row['aksi']; ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['tabel']; ?></td>
                        <td><?= $row['keterangan']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

<?php require_once 'layouts/footer.php';?>
