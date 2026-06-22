<?php

require_once '../koneksi.php';
require_once '../functions.php';
session_start();
cek_admin();

$kode_mk = $_GET['kode_mk'] ?? '';

if ($kode_mk) {
    mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE kode_mk='$kode_mk'");
    catat_log($koneksi, 'Hapus', 'mata_kuliah', "Menghapus MK Kode=$kode_mk");
}

header("Location: mata_kuliah.php");
exit;
