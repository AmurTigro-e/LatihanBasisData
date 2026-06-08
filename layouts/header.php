<?php
/**
 * HEADER TEMPLATE & SECURITY CHECK
 * File ini memulai session dan memastikan bahwa pengguna telah login sebelum
 * dapat mengakses halaman dashboard. Jika belum login, otomatis dialihkan ke login.
 */

// 1. Memulai PHP Session untuk mendeteksi status login
session_start();

// 2. Proteksi Halaman: Cek apakah session user_id sudah ada
if (!isset($_SESSION['user_id'])) {
    header("Location: " . $base_url . "/login.php");
    exit;
}

// 3. Konfigurasi Judul Halaman Dinamis (jika variabel $page_title belum diatur)
if (!isset($page_title)) {
    $page_title = "Latihan Basis Data";
}

$base_url = '/LatihanBasisData';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title; ?> - Latihan Basis Data</title>
    
    <!-- Script Cegah Flash Tema saat Reload Halaman -->
    <script>
        const savedTheme = localStorage.getItem('theme') || 'blue';
        document.documentElement.className = 'theme-' + savedTheme;
    </script>
    
    <!-- Link CSS Custom Proyek -->
    <link rel="stylesheet" href="<?= $base_url; ?>/assets/css/style.css">
    
    <!-- Link FontAwesome untuk Icon (Menggunakan CDN gratis cdnjs) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Wrapper Utama: Menggabungkan Sidebar dan Main Content -->
    <div class="wrapper">
