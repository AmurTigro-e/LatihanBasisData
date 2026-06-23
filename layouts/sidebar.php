<?php

$base_url = '/LatihanBasisData';

$current_page = ltrim(str_replace($base_url, '', $_SERVER['PHP_SELF']), '/');

$sidebar_menus = [
    [
        'label' => 'Dashboard',
        'url'   => $base_url . '/dashboard.php',
        'icon'  => 'fa-solid fa-chart-line'
    ],
    [
        'label' => 'Data Dosen',
        'url'   => $base_url . '/dosen/dosen.php',
        'icon'  => 'fa-solid fa-chalkboard-user'
    ],
    [
        'label' => 'Data Mahasiswa',
        'url'   => $base_url . '/mahasiswa/mahasiswa.php',
        'icon'  => 'fa-solid fa-user-graduate'
    ],
    [
        'label' => 'Data Mata Kuliah',
        'url'   => $base_url . '/mata_kuliah/mata_kuliah.php',
        'icon'  => 'fa-solid fa-book'
    ],
    [
        'label' => 'Data KRS',
        'url'   => $base_url . '/krs/krs.php',
        'icon'  => 'fa-solid fa-clipboard-list'
    ],
    [
        'label' => 'Data Nilai',
        'url'   => $base_url . '/nilai/nilai.php',
        'icon'  => 'fa-solid fa-graduation-cap'
    ],
    [
        'label' => 'Konfirmasi KRS',
        'url'   => $base_url . '/konfirmasi_krs.php',
        'icon'  => 'fa-solid fa-check-double',
        'dosen' => true
    ],
    [
        'label' => 'Log Aktivitas',
        'url'   => $base_url . '/log_aktivitas.php',
        'icon'  => 'fa-solid fa-clock-rotate-left',
        'admin' => true
    ],
    [
        'label' => 'Backup Database',
        'url'   => $base_url . '/backup.php',
        'icon'  => 'fa-solid fa-database',
        'admin' => true
    ]
];
?>

<!-- Bagian HTML Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Header Sidebar (Logo & Nama Proyek) -->
    <div class="sidebar-header">
        <div class="logo-icon">A</div>
        <span class="logo-text">Akademik</span>
    </div>

    <!-- Daftar Navigasi -->
    <ul class="sidebar-menu">
        <li class="menu-label">Menu Utama</li>
        
        <?php foreach ($sidebar_menus as $menu) : ?>
            <?php 
                if (!empty($menu['admin']) && $_SESSION['role'] !== 'Admin') continue;
                if (!empty($menu['dosen']) && $_SESSION['role'] !== 'Dosen') continue;
                $is_active = ($current_page == $menu['url']) ? 'active' : '';
            ?>
            <li class="menu-item <?= $is_active; ?>">
                <a href="<?= $menu['url']; ?>">
                    <i class="<?= $menu['icon']; ?>"></i>
                    <span><?= $menu['label']; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>
