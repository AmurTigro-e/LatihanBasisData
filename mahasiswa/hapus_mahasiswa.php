<?php

require_once '../koneksi.php';
require_once '../functions.php';
session_start();
cek_admin();

$nim = $_GET['nim'] ?? '';

if ($nim) {
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");
    catat_log($koneksi, 'Hapus', 'mahasiswa', "Menghapus mahasiswa NIM=$nim");
}

header("Location: mahasiswa.php");
exit;
