<?php

function catat_log($koneksi, $aksi, $tabel, $keterangan) {
    $id_user    = $_SESSION['user_id'] ?? 0;
    $username   = $_SESSION['username'] ?? 'unknown';
    $keterangan = mysqli_real_escape_string($koneksi, $keterangan);

    mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, username, aksi, tabel, keterangan) VALUES ('$id_user', '$username', '$aksi', '$tabel', '$keterangan')");
}
