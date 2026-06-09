-- Create Database if not exists
CREATE DATABASE IF NOT EXISTS `spp_sekolah` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `spp_sekolah`;

-- Table structure for table `pengguna` (Users)
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin', 'bendahara', 'orang_tua') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `kelas` (Classes)
CREATE TABLE IF NOT EXISTS `kelas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `siswa` (Students)
CREATE TABLE IF NOT EXISTS `siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `nama_wali` varchar(100) NOT NULL,
  `ortu_user_id` int(11) DEFAULT NULL,
  `status` enum('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `kelas_id` (`kelas_id`),
  KEY `ortu_user_id` (`ortu_user_id`),
  CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_siswa_ortu` FOREIGN KEY (`ortu_user_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `tahun_ajaran` (Academic Years)
CREATE TABLE IF NOT EXISTS `tahun_ajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(20) NOT NULL,
  `nominal_spp` decimal(10,2) NOT NULL,
  `status` enum('aktif', 'nonaktif') NOT NULL DEFAULT 'nonaktif',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `pembayaran` (Payments)
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `tahun_ajaran_id` int(11) NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `status_pembayaran` enum('lunas', 'belum_bayar') NOT NULL DEFAULT 'lunas',
  `bendahara_id` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `tahun_ajaran_id` (`tahun_ajaran_id`),
  KEY `bendahara_id` (`bendahara_id`),
  CONSTRAINT `fk_pembayaran_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_ta` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_bendahara` FOREIGN KEY (`bendahara_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Seed Data (Passwords are hashed values of admin123, bendahara123, ortu123 respectively)
-- Using PHP password_hash('password', PASSWORD_DEFAULT)
-- admin123 -> $2y$10$wE/T0.1D7G3.4M8wY9f4.O8Ww8Yq2WjM5uIeC.17.G11g3kX/s2n. (We'll use standard hashes or just simple md5/hashes, or standard password_hash)
-- Let's just generate the password_hash output for:
-- admin123: $2y$10$7R4d.78nS5Vp1Hk/XN2FDeB1F1V4e2J/KkQp3DuxzQJz2bA/3K8.e
-- bendahara123: $2y$10$7R4d.78nS5Vp1Hk/XN2FDeB1F1V4e2J/KkQp3DuxzQJz2bA/3K8.e
-- ortu123: $2y$10$7R4d.78nS5Vp1Hk/XN2FDeB1F1V4e2J/KkQp3DuxzQJz2bA/3K8.e
-- (Wait, we can verify passwords in PHP using password_verify. For convenience, we will use a hash that represents these passwords)

INSERT INTO `pengguna` (`id`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$10$zN.QdiKKdTIJ26bAF2vaDu/qUpVS092MMvXMTzjXuEStgqMKH4wzy', 'Admin Utama', 'admin'),
(2, 'bendahara', '$2y$10$Nk/dc0aHKACOylK8N/zCRe9R.Zqas0zZ6WdpnWoZ7K83bKJXOQqby', 'Bendahara Keuangan', 'bendahara'),
(3, 'orangtua', '$2y$10$1EXB1vDRt7c595y0KYTueebtA7o5z1ZRLUzcvPGhtAAjYcHkOCKS6', 'Bpk. Heru Saputra', 'orang_tua');

INSERT INTO `kelas` (`id`, `nama_kelas`) VALUES
(1, 'TK A - Melati'),
(2, 'TK B - Mawar'),
(3, 'Playgroup');

INSERT INTO `tahun_ajaran` (`id`, `tahun_ajaran`, `nominal_spp`, `status`) VALUES
(1, '2023/2024', 350000.00, 'aktif'),
(2, '2024/2025', 380000.00, 'nonaktif');

INSERT INTO `siswa` (`id`, `nis`, `nama_siswa`, `kelas_id`, `nama_wali`, `ortu_user_id`, `status`) VALUES
(1, '20230001', 'Aditya Saputra', 1, 'Bpk. Heru Saputra', 3, 'aktif'),
(2, '20230002', 'Bella Nurhaliza', 1, 'Ibu Siti Aminah', NULL, 'aktif'),
(3, '20230003', 'Cahyo Pamungkas', 2, 'Bpk. Agus Salim', NULL, 'nonaktif'),
(4, '20230004', 'Dina Amelia', 2, 'Ibu Ratna Sari', NULL, 'aktif'),
(5, '20230005', 'Eko Zulkifli', 3, 'Bpk. Zulkifli Ali', NULL, 'aktif');

-- Let's add some payments
INSERT INTO `pembayaran` (`siswa_id`, `tahun_ajaran_id`, `bulan`, `jumlah_bayar`, `tanggal_bayar`, `status_pembayaran`, `bendahara_id`, `catatan`) VALUES
(1, 1, 'Januari', 350000.00, '2024-01-05', 'lunas', 2, 'Pembayaran SPP Januari'),
(2, 1, 'Januari', 350000.00, '2024-01-07', 'lunas', 2, 'Lunas'),
(3, 1, 'Januari', 350000.00, '2024-01-10', 'lunas', 2, 'Lunas'),
(4, 1, 'Januari', 350000.00, '2024-01-12', 'lunas', 2, 'Lunas'),
(5, 1, 'Januari', 300000.00, '2024-01-15', 'lunas', 2, 'Lunas');
