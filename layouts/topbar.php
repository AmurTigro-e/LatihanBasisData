<?php

$base_url = '/LatihanBasisData';
?>

<!-- Mulai Area Main Content (Isi Utama Halaman) -->
<div class="main-content">
    
    <!-- Topbar (Header Atas) -->
    <header class="topbar">
        <!-- Sisi Kiri Topbar: Tombol Toggle & Judul Halaman -->
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title"><?= isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
        </div>

        <!-- Sisi Kanan Topbar: Profil Dropdown & Tema -->
        <div class="topbar-right">
            
            <!-- Selector Tema (3 Opsi Bulatan Warna) -->
            <div class="theme-selector">
                <span class="theme-label-text" title="Pilih Tema Halaman">
                    <i class="fa-solid fa-palette"></i>
                </span>
                <button type="button" class="theme-dot theme-dot-blue" onclick="setTheme('blue')" title="Tema Ocean Blue"></button>
                <button type="button" class="theme-dot theme-dot-green" onclick="setTheme('green')" title="Tema Emerald Green"></button>
                <button type="button" class="theme-dot theme-dot-purple" onclick="setTheme('purple')" title="Tema Violet Purple"></button>
            </div>

            <div class="profile-dropdown-wrapper">
                
                <!-- Tombol Pemicu Dropdown Profil -->
                <button class="profile-trigger" id="profileTrigger">
                    <div class="profile-info">
                        <span class="profile-name"><?= htmlspecialchars($_SESSION['nama']); ?></span>
                        <span class="profile-role"><?= htmlspecialchars($_SESSION['role']); ?></span>
                    </div>
                    <!-- Mengambil inisial huruf pertama nama user sebagai avatar -->
                    <div class="avatar">
                        <?= strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>
                </button>

                <!-- Isi Dropdown Menu (Muncul saat Profile Trigger diklik) -->
                <ul class="profile-dropdown" id="profileDropdown">
                    <li class="dropdown-header">
                        <p>Masuk sebagai:</p>
                        <strong>@<?= htmlspecialchars($_SESSION['username']); ?></strong>
                    </li>
                    <li class="dropdown-item">
                        <a href="<?= $base_url; ?>/profile.php">
                            <i class="fa-solid fa-user-gear"></i>
                            <span>Profil & Reset Password</span>
                        </a>
                    </li>
                    <li class="dropdown-item logout">
                        <a href="<?= $base_url; ?>/logout.php">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </header>

    <!-- Content Body: Area tempat isi halaman spesifik dirender -->
    <main class="content-body">
