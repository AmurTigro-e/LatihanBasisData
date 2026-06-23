<?php

$page_title = "Dashboard";

require_once 'koneksi.php';
require_once 'layouts/header.php';
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

$role = $_SESSION['role'];
?>

<div class="card welcome-card">
    <h2 class="card-title">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
    <p>Anda masuk sebagai role <strong><?= htmlspecialchars($role); ?></strong>.</p>
</div>

<?php if ($role === 'Admin'): ?>

<div class="grid-stats">
    <?php
    $total_dosen = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM dosen"))['total'];
    $total_mhs   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM mahasiswa"))['total'];
    $total_mk    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM mata_kuliah"))['total'];
    $total_krs   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM krs"))['total'];
    ?>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Dosen</span>
            <span class="stat-value"><?= $total_dosen; ?></span>
        </div>
        <div class="stat-icon primary"><i class="fa-solid fa-chalkboard-user"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Mahasiswa</span>
            <span class="stat-value"><?= $total_mhs; ?></span>
        </div>
        <div class="stat-icon accent"><i class="fa-solid fa-user-graduate"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Mata Kuliah</span>
            <span class="stat-value"><?= $total_mk; ?></span>
        </div>
        <div class="stat-icon success"><i class="fa-solid fa-book"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total KRS</span>
            <span class="stat-value"><?= $total_krs; ?></span>
        </div>
        <div class="stat-icon warning"><i class="fa-solid fa-clipboard-list"></i></div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h3 class="card-title"><i class="fa-solid fa-chalkboard-user"></i> Data Dosen</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr><th>NIDN</th><th>Nama</th><th>Keahlian</th></tr>
                </thead>
                <tbody>
                    <?php $dosen = mysqli_query($koneksi, "SELECT * FROM dosen"); while($d = mysqli_fetch_assoc($dosen)): ?>
                    <tr>
                        <td><?= $d['nidn']; ?></td>
                        <td><?= $d['nama_dosen']; ?></td>
                        <td><?= $d['keahlian']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title"><i class="fa-solid fa-user-graduate"></i> Data Mahasiswa</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr><th>NIM</th><th>Nama</th><th>Jurusan</th></tr>
                </thead>
                <tbody>
                    <?php $mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa"); while($m = mysqli_fetch_assoc($mhs)): ?>
                    <tr>
                        <td><?= $m['nim']; ?></td>
                        <td><?= $m['nama']; ?></td>
                        <td><?= $m['jurusan']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php elseif ($role === 'Dosen'): ?>

<?php
$pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM krs JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk WHERE mk.nidn = '{$_SESSION['nidn']}' AND krs.status = 'pending'"))['total'];
$mk_dosen = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE nidn = '{$_SESSION['nidn']}'");
?>

<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Pengajuan KRS Menunggu</span>
            <span class="stat-value"><?= $pending; ?></span>
        </div>
        <div class="stat-icon warning"><i class="fa-solid fa-clock"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Mata Kuliah Diajar</span>
            <span class="stat-value"><?= mysqli_num_rows($mk_dosen); ?></span>
        </div>
        <div class="stat-icon primary"><i class="fa-solid fa-book"></i></div>
    </div>
</div>

<?php if ($pending > 0): ?>
<div class="card">
    <p><a href="konfirmasi_krs.php" class="btn btn-primary">Lihat & Konfirmasi Pengajuan</a></p>
</div>
<?php endif; ?>

<div class="card">
    <h3 class="card-title">Mata Kuliah yang Diajar</h3>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Kode</th><th>Nama MK</th><th>SKS</th></tr>
            </thead>
            <tbody>
                <?php mysqli_data_seek($mk_dosen, 0); while($mk = mysqli_fetch_assoc($mk_dosen)): ?>
                <tr>
                    <td><?= $mk['kode_mk']; ?></td>
                    <td><?= $mk['nama_mk']; ?></td>
                    <td><?= $mk['sks']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php else: ?>

<?php
$nim = $_SESSION['nim'];
$krs_saya = mysqli_query($koneksi, "SELECT krs.*, mk.nama_mk, mk.sks, d.nama_dosen FROM krs JOIN mata_kuliah mk ON krs.kode_mk = mk.kode_mk LEFT JOIN dosen d ON mk.nidn = d.nidn WHERE krs.nim = '$nim' ORDER BY krs.id_krs DESC");
$jadwal = mysqli_query($koneksi, "SELECT j.*, mk.nama_mk, d.nama_dosen FROM jadwal_kuliah j JOIN mata_kuliah mk ON j.kode_mk = mk.kode_mk LEFT JOIN dosen d ON mk.nidn = d.nidn JOIN krs ON krs.kode_mk = j.kode_mk AND krs.nim = '$nim' AND krs.status = 'disetujui' ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat'), j.jam_mulai");
?>

<div class="card">
    <h3 class="card-title"><i class="fa-solid fa-calendar-week"></i> Jadwal Kuliah</h3>
    <?php if (mysqli_num_rows($jadwal) == 0): ?>
    <p style="color:var(--text-muted);">Belum ada jadwal kuliah.</p>
    <?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>Hari</th><th>Jam</th><th>Mata Kuliah</th><th>Dosen</th><th>Ruang</th></tr>
            </thead>
            <tbody>
                <?php while($j = mysqli_fetch_assoc($jadwal)): ?>
                <tr>
                    <td><strong><?= $j['hari']; ?></strong></td>
                    <td><?= substr($j['jam_mulai'], 0, 5); ?> - <?= substr($j['jam_selesai'], 0, 5); ?></td>
                    <td><?= $j['nama_mk']; ?></td>
                    <td><?= $j['nama_dosen']; ?></td>
                    <td><?= $j['ruang']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <h3 class="card-title"><i class="fa-solid fa-clipboard-list"></i> Daftar KRS</h3>
    <?php if (mysqli_num_rows($krs_saya) == 0): ?>
    <p style="color:var(--text-muted);">Belum ada KRS. <a href="krs/tambah_krs.php" style="color:var(--primary);">Ajukan KRS sekarang</a>.</p>
    <?php else: ?>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr><th>No</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen</th><th>Semester</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while($k = mysqli_fetch_assoc($krs_saya)):
                    $badge = match($k['status']) {
                        'disetujui' => 'style="color:#059669;background:#d1fae5;padding:2px 10px;border-radius:10px;font-size:12px;"',
                        'ditolak' => 'style="color:#dc2626;background:#fee2e2;padding:2px 10px;border-radius:10px;font-size:12px;"',
                        default => 'style="color:#d97706;background:#fef3c7;padding:2px 10px;border-radius:10px;font-size:12px;"'
                    };
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $k['nama_mk']; ?></td>
                    <td><?= $k['sks']; ?></td>
                    <td><?= $k['nama_dosen']; ?></td>
                    <td><?= $k['semester']; ?></td>
                    <td><span <?= $badge; ?>><?= ucfirst($k['status']); ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php endif; ?>

<?php require_once 'layouts/footer.php';?>
