-- Skema Database MySQL sesuai Gambar Kerja UKK RPL 2020/2021 Paket 1 (Kode 2136)
-- Nama Database : ukk21_no.peserta
-- Nama Tabel    : user_no.peserta

CREATE DATABASE IF NOT EXISTS `praktik`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `praktik`;

CREATE TABLE IF NOT EXISTS `usr` (
  `id_user` int(4) NOT NULL AUTO_INCREMENT,
  `username` varchar(8) NOT NULL,
  `password` varchar(8) NOT NULL,
  `nama` varchar(24) NOT NULL,
  `alamat` varchar(48) NOT NULL,
  `no_telp` varchar(15) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `akses` enum('admin','umum') NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal untuk pengujian Login Admin dan User Umum
INSERT INTO `usr` (`username`, `password`, `nama`, `alamat`, `no_telp`, `jk`, `akses`) VALUES
('admin', 'admin123', 'Administrator', 'Jl. Merdeka No. 1', '081234567890', 'L', 'admin');
