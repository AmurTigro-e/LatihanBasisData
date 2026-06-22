<?php

require_once '../koneksi.php';
require_once '../functions.php';
session_start();
cek_admin();

$nidn = $_GET['nidn'] ?? '';

if ($nidn) {
    mysqli_query($koneksi, "DELETE FROM dosen WHERE nidn='$nidn'");
    catat_log($koneksi, 'Hapus', 'dosen', "Menghapus dosen NIDN=$nidn");
}

header("Location: dosen.php");
exit;
