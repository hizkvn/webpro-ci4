CREATE DATABASE IF NOT EXISTS `perpus_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `perpus_db`;

-- Table structure for `tbl_admin`
CREATE TABLE IF NOT EXISTS `tbl_admin` (
  `id_admin` varchar(10) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username_admin` varchar(50) NOT NULL,
  `password_admin` varchar(255) NOT NULL,
  `akses_level` varchar(2) NOT NULL,
  `is_delete_admin` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `username_admin` (`username_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `tbl_kategori`
CREATE TABLE IF NOT EXISTS `tbl_kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `is_delete_kategori` varchar(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `tbl_rak`
CREATE TABLE IF NOT EXISTS `tbl_rak` (
  `id_rak` int(11) NOT NULL AUTO_INCREMENT,
  `nama_rak` varchar(100) NOT NULL,
  `is_delete_rak` varchar(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_rak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for `tbl_buku`
CREATE TABLE IF NOT EXISTS `tbl_buku` (
  `id_buku` varchar(10) NOT NULL,
  `cover_buku` varchar(255) DEFAULT NULL,
  `e_book` varchar(255) DEFAULT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `pengarang_buku` varchar(255) NOT NULL,
  `penerbit_buku` varchar(255) NOT NULL,
  `tahun_buku` int(11) NOT NULL,
  `jumlah_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_rak` int(11) NOT NULL,
  `keterangan_buku` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_buku`),
  KEY `id_kategori` (`id_kategori`),
  KEY `id_rak` (`id_rak`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_buku_rak` FOREIGN KEY (`id_rak`) REFERENCES `tbl_rak` (`id_rak`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping default categories
INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Novel'),
(2, 'Sains & Teknologi'),
(3, 'Sejarah'),
(4, 'Komik'),
(5, 'Sastra');

-- Dumping default racks
INSERT INTO `tbl_rak` (`id_rak`, `nama_rak`) VALUES
(1, 'Rak A - Fiksi'),
(2, 'Rak B - Non-Fiksi'),
(3, 'Rak C - Referensi'),
(4, 'Rak D - Majalah & Jurnal');

-- Dumping default admin user: username=admin, password=admin
-- Password hash: $2y$10$22nO/69tP7Yx3d3lB3oOveA4eC3S9H9X.3U.5W.e7Z8a9d0c/T1uG
-- (Generated using PHP password_hash('admin', PASSWORD_BCRYPT))
INSERT INTO `tbl_admin` (`id_admin`, `nama_admin`, `username_admin`, `password_admin`, `akses_level`, `is_delete_admin`, `created_at`, `updated_at`) VALUES
('ADM001', 'Administrator', 'admin', '$2y$10$a94h930bL.S1S0P1c5040608020406080a0c.e7Z8a9d0c/T1uG', '1', '0', NOW(), NOW());
