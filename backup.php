<?php

$page_title = "Backup Database";

require_once 'koneksi.php';
require_once 'functions.php';

$base_url = '/LatihanBasisData';
$backup_dir = __DIR__ . '/backup';

// Handle download SEBELUM layout (agar header() bisa work)
if (isset($_GET['action']) && $_GET['action'] === 'download' && isset($_GET['file'])) {
    $filepath = $backup_dir . '/' . basename($_GET['file']);
    if (file_exists($filepath)) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
}

if (!is_dir($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

$message = '';

if (isset($_GET['action']) && $_GET['action'] === 'backup') {
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backup_dir . '/' . $filename;

    $tables = [];
    $result = mysqli_query($koneksi, "SHOW TABLES");
    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    $sql = "-- Backup Database: db_akademik\n";
    $sql .= "-- Tanggal: " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $sql .= "START TRANSACTION;\n";
    $sql .= "SET time_zone = \"+00:00\";\n\n";

    foreach ($tables as $table) {
        $create = mysqli_query($koneksi, "SHOW CREATE TABLE $table");
        $create_row = mysqli_fetch_row($create);
        $sql .= "\n-- --------------------------------------------------------\n";
        $sql .= "-- Struktur tabel `$table`\n";
        $sql .= "-- --------------------------------------------------------\n\n";
        $sql .= $create_row[1] . ";\n\n";

        $data = mysqli_query($koneksi, "SELECT * FROM $table");
        $num_rows = mysqli_num_rows($data);
        $num_fields = mysqli_num_fields($data);

        if ($num_rows > 0) {
            $sql .= "-- Dumping data untuk tabel `$table`\n\n";
            while ($row = mysqli_fetch_row($data)) {
                $sql .= "INSERT INTO `$table` VALUES (";
                for ($j = 0; $j < $num_fields; $j++) {
                    $row[$j] = isset($row[$j]) ? "'" . mysqli_real_escape_string($koneksi, $row[$j]) . "'" : 'NULL';
                    $sql .= $row[$j];
                    if ($j < $num_fields - 1) $sql .= ', ';
                }
                $sql .= ");\n";
            }
            $sql .= "\n";
        }
    }

    if (file_put_contents($filepath, $sql)) {
        $message = "<div class='alert alert-success'>Backup berhasil: $filename</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal membuat backup</div>";
    }
}

require_once 'layouts/header.php';
cek_admin();
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

$backup_files = glob($backup_dir . '/*.sql');
usort($backup_files, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

echo $message;
?>

    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 class="card-title">Backup Database</h2>
            <a href="?action=backup" class="btn btn-primary" onclick="return confirm('Buat backup database sekarang?')">
                <i class="fa-solid fa-database"></i> Backup Sekarang
            </a>
        </div>
        <p style="color:var(--text-muted);font-size:14px;">Mengekspor seluruh tabel database ke file SQL.</p>
    </div>

    <div class="card">
        <h3 class="card-title">Riwayat Backup</h3>

        <?php if (empty($backup_files)): ?>
            <p style="color:var(--text-muted);">Belum ada backup. Klik "Backup Sekarang" untuk membuat backup pertama.</p>
        <?php else: ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($backup_files as $file):
                            $filename = basename($file);
                            $size = filesize($file);
                            $size_str = $size > 1024 ? round($size / 1024, 2) . ' KB' : $size . ' B';
                            $date = date('Y-m-d H:i:s', filemtime($file));
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $filename; ?></td>
                            <td><?= $size_str; ?></td>
                            <td><?= $date; ?></td>
                            <td>
                                <a href="?action=download&file=<?= $filename; ?>" class="btn-action btn-edit">
                                    <i class="fa-solid fa-download"></i> Download
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php require_once 'layouts/footer.php';?>
