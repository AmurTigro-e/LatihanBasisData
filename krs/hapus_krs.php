<?php

require_once '../koneksi.php';
require_once '../functions.php';
session_start();
cek_admin();

$id_krs = $_GET['id_krs'] ?? '';

if ($id_krs) {
    mysqli_query($koneksi, "DELETE FROM krs WHERE id_krs='$id_krs'");
    catat_log($koneksi, 'Hapus', 'krs', "Menghapus KRS ID=$id_krs");
}

header("Location: krs.php");
exit;
