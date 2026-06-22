<?php

require_once '../koneksi.php';
require_once '../functions.php';
session_start();
cek_admin();

$id_nilai = $_GET['id_nilai'] ?? '';

if ($id_nilai) {
    mysqli_query($koneksi, "DELETE FROM nilai WHERE id_nilai='$id_nilai'");
    catat_log($koneksi, 'Hapus', 'nilai', "Menghapus nilai ID=$id_nilai");
}

header("Location: nilai.php");
exit;
