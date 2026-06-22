-- Backup Database: db_akademik
-- Tanggal: 2026-06-22 15:56:57

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


-- --------------------------------------------------------
-- Struktur tabel `dosen`
-- --------------------------------------------------------

CREATE TABLE `dosen` (
  `nidn` varchar(10) NOT NULL,
  `nama_dosen` varchar(50) DEFAULT NULL,
  `keahlian` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`nidn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `dosen`

INSERT INTO `dosen` VALUES ('A001', 'Arie setiawan', 'DataBase');


-- --------------------------------------------------------
-- Struktur tabel `krs`
-- --------------------------------------------------------

CREATE TABLE `krs` (
  `id_krs` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(10) DEFAULT NULL,
  `kode_mk` varchar(10) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `tahun_ajaran` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id_krs`),
  KEY `nim` (`nim`),
  KEY `kode_mk` (`kode_mk`),
  CONSTRAINT `krs_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`),
  CONSTRAINT `krs_ibfk_2` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `krs`

INSERT INTO `krs` VALUES ('1', 'A001', 'MK01', '1', '2025');


-- --------------------------------------------------------
-- Struktur tabel `log_aktivitas`
-- --------------------------------------------------------

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `tabel` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `log_aktivitas`

INSERT INTO `log_aktivitas` VALUES ('1', '1', 'admin', 'Tambah', 'dosen', 'Menambahkan dosen NIDN=A001, Nama=Arie setiawan', '2026-06-22 20:47:49');
INSERT INTO `log_aktivitas` VALUES ('2', '1', 'admin', 'Tambah', 'mahasiswa', 'Menambahkan mahasiswa NIM=A001, Nama=Ariq Eka Wiyono', '2026-06-22 20:48:38');
INSERT INTO `log_aktivitas` VALUES ('3', '1', 'admin', 'Tambah', 'mata_kuliah', 'Menambahkan MK Kode=MK01, Nama=DataBase', '2026-06-22 20:52:34');


-- --------------------------------------------------------
-- Struktur tabel `mahasiswa`
-- --------------------------------------------------------

CREATE TABLE `mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `mahasiswa`

INSERT INTO `mahasiswa` VALUES ('A001', 'Ariq Eka Wiyono', 'Bandung', 'Informatika');


-- --------------------------------------------------------
-- Struktur tabel `mata_kuliah`
-- --------------------------------------------------------

CREATE TABLE `mata_kuliah` (
  `kode_mk` varchar(10) NOT NULL,
  `nama_mk` varchar(50) DEFAULT NULL,
  `sks` int(11) DEFAULT NULL,
  `nidn` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`kode_mk`),
  KEY `nidn` (`nidn`),
  CONSTRAINT `mata_kuliah_ibfk_1` FOREIGN KEY (`nidn`) REFERENCES `dosen` (`nidn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `mata_kuliah`

INSERT INTO `mata_kuliah` VALUES ('MK01', 'DataBase', '3', 'A001');


-- --------------------------------------------------------
-- Struktur tabel `nilai`
-- --------------------------------------------------------

CREATE TABLE `nilai` (
  `id_nilai` int(11) NOT NULL AUTO_INCREMENT,
  `id_krs` int(11) DEFAULT NULL,
  `nilai_angka` float DEFAULT NULL,
  `nilai_huruf` char(2) DEFAULT NULL,
  PRIMARY KEY (`id_nilai`),
  KEY `id_krs` (`id_krs`),
  CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_krs`) REFERENCES `krs` (`id_krs`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `nilai`

INSERT INTO `nilai` VALUES ('1', '1', '95', 'A');


-- --------------------------------------------------------
-- Struktur tabel `users`
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('Admin','User') NOT NULL DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `users`

INSERT INTO `users` VALUES ('1', 'admin', '$2y$10$C/.90zEBd0WPe03rx.p77uEb0PvetwQFJEGjaZyJFmoT/S7o0.d8C', 'Administrator', 'admin@latihan.com', 'Admin', '2026-06-22 20:33:45');
INSERT INTO `users` VALUES ('2', 'user', '$2y$10$nQ/Mz8YEPLFoeGLdxXunb.lUoJFHnfyYN3P37039Hq7rGY2Lhg9kS', 'User Latihan', 'user@latihan.com', 'User', '2026-06-22 20:33:45');

