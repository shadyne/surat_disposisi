-- SINOPAL - Sistem Nomor Persuratan dan Link
-- Database: db_surat

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Drop tables if exist
DROP TABLE IF EXISTS `tbl_link`;
DROP TABLE IF EXISTS `tbl_surat_keluar`;
DROP TABLE IF EXISTS `tbl_surat_masuk`;
DROP TABLE IF EXISTS `tbl_klasifikasi`;
DROP TABLE IF EXISTS `tbl_user`;

-- --------------------------------------------------------
-- Tabel: tbl_user
-- --------------------------------------------------------
CREATE TABLE `tbl_user` (
  `id_user` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `level` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `tgl_daftar` varchar(30) DEFAULT NULL,
  `terakhir_login` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Password default: "admin" (md5)
INSERT INTO `tbl_user` VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', 'admin@sinopal.id', 'admin', 'aktif', '2026-01-01', NULL),
(2, 'user',  '21232f297a57a5a743894a0e4a801fc3', 'User Sinopal',  'user@sinopal.id',  'user',  'aktif', '2026-01-01', NULL);

-- --------------------------------------------------------
-- Tabel: tbl_klasifikasi
-- --------------------------------------------------------
CREATE TABLE `tbl_klasifikasi` (
  `id_klasifikasi` int(10) NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) NOT NULL,
  `keterangan` text,
  PRIMARY KEY (`id_klasifikasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `tbl_klasifikasi` VALUES
(1, 'KH.04.02', 'Keuangan dan Administrasi Umum'),
(2, 'KU.01.01', 'Surat Umum'),
(3, 'PD.00.01', 'Pendidikan dan Pengajaran'),
(4, 'KP.07.06', 'Kepegawaian');

-- --------------------------------------------------------
-- Tabel: tbl_surat_masuk
-- --------------------------------------------------------
CREATE TABLE `tbl_surat_masuk` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `no_surat` varchar(150) DEFAULT NULL,
  `tgl_diterima` date DEFAULT NULL,
  `perihal` text,
  `pengirim` varchar(150) DEFAULT NULL,
  `keterangan` text,
  `id_user` int(10) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- Tabel: tbl_surat_keluar
-- --------------------------------------------------------
CREATE TABLE `tbl_surat_keluar` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `id_klasifikasi` int(10) DEFAULT NULL,
  `kode_pengolah` varchar(50) DEFAULT 'F.XVIII.15.2',
  `no_agenda` varchar(20) DEFAULT NULL,
  `no_surat` varchar(200) DEFAULT NULL,
  `tgl_pembuatan` date DEFAULT NULL,
  `tujuan` varchar(200) DEFAULT NULL,
  `perihal` text,
  `lampiran` varchar(20) DEFAULT '-',
  `tembusan` varchar(200) DEFAULT NULL,
  `jumlah_no_dipakai` int(5) DEFAULT 1,
  `catatan` text,
  `tgl_pelaksanaan` date DEFAULT NULL,
  `unit_pengolah` varchar(200) DEFAULT NULL,
  `jenis_naskah` varchar(100) DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_klasifikasi` (`id_klasifikasi`),
  CONSTRAINT `fk_klasifikasi` FOREIGN KEY (`id_klasifikasi`) REFERENCES `tbl_klasifikasi` (`id_klasifikasi`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- Tabel: tbl_link
-- --------------------------------------------------------
CREATE TABLE `tbl_link` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `url` text NOT NULL,
  `keterangan` text,
  `id_user` int(10) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

COMMIT;
