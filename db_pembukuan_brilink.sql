-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 08 Des 2026 pada 07.34
-- Versi server: 8.0.31
-- Versi PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pembukuan_brilink`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kas_laci`
--

DROP TABLE IF EXISTS `kas_laci`;
CREATE TABLE IF NOT EXISTS `kas_laci` (
  `id_kas` int NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `saldo_awal_laci` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_akhir_laci` decimal(15,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id_kas`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `kas_laci`
--

INSERT INTO `kas_laci` (`id_kas`, `tanggal`, `saldo_awal_laci`, `saldo_akhir_laci`) VALUES
(2, '2026-12-07', '5000000.00', '5000000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_bank`
--

DROP TABLE IF EXISTS `master_bank`;
CREATE TABLE IF NOT EXISTS `master_bank` (
  `id_bank` int NOT NULL AUTO_INCREMENT,
  `nama_bank` varchar(50) NOT NULL,
  `nomor_rekening` varchar(30) DEFAULT NULL,
  `saldo_awal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_saat_ini` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_bank`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `master_bank`
--

INSERT INTO `master_bank` (`id_bank`, `nama_bank`, `nomor_rekening`, `saldo_awal`, `saldo_saat_ini`, `created_at`) VALUES
(13, 'BRI ANTO', '02000000222022222', '10000000.00', '10000000.00', '2026-12-07 09:07:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_jenis_transaksi`
--

DROP TABLE IF EXISTS `master_jenis_transaksi`;
CREATE TABLE IF NOT EXISTS `master_jenis_transaksi` (
  `id_jenis` int NOT NULL AUTO_INCREMENT,
  `nama_transaksi` varchar(50) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_jenis`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `master_jenis_transaksi`
--

INSERT INTO `master_jenis_transaksi` (`id_jenis`, `nama_transaksi`, `keterangan`) VALUES
(1, 'Tarik Tunai', NULL),
(2, 'Transfer Sesama BRI', NULL),
(3, 'Transfer Antar Bank', NULL),
(4, 'Top Up E-Wallet', NULL),
(5, 'Bayar Tagihan / PPOB', NULL),
(6, 'Setor Tunai', NULL),
(7, 'Tarik Tunai', 'Penarikan uang tunai via kartu ATM / BRImo'),
(8, 'Transfer Sesama BRI', 'Transfer antar rekening Bank BRI'),
(9, 'Transfer Antar Bank', 'Transfer ke bank lain (Mandiri, BCA, BNI, dll)'),
(10, 'Setor Tunai', 'Setor uang tunai ke rekening bank'),
(11, 'Top Up E-Wallet', 'Isi saldo DANA, OVO, GoPay, ShopeePay, LinkAja'),
(12, 'Bayar Tagihan / PPOB', 'Token Listrik PLN, PDAM, BPJS, Pulsa, Paket Data');

-- --------------------------------------------------------

--
-- Struktur dari tabel `piutang_brilink`
--

DROP TABLE IF EXISTS `piutang_brilink`;
CREATE TABLE IF NOT EXISTS `piutang_brilink` (
  `id_piutang` int NOT NULL AUTO_INCREMENT,
  `tgl_piutang` datetime NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(25) DEFAULT NULL,
  `nominal_piutang` decimal(15,2) NOT NULL DEFAULT '0.00',
  `biaya_admin` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_tagihan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` text,
  `status` enum('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  `tgl_lunas` datetime DEFAULT NULL,
  `metode_bayar` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_piutang`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `piutang_brilink`
--

INSERT INTO `piutang_brilink` (`id_piutang`, `tgl_piutang`, `nama_pelanggan`, `no_hp`, `nominal_piutang`, `biaya_admin`, `total_tagihan`, `keterangan`, `status`, `tgl_lunas`, `metode_bayar`) VALUES
(1, '2026-12-08 06:55:45', 'Basri', '08537828095', '100000.00', '5000.00', '105000.00', 'Belum bayar', 'belum_lunas', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_brilink`
--

DROP TABLE IF EXISTS `transaksi_brilink`;
CREATE TABLE IF NOT EXISTS `transaksi_brilink` (
  `no_transaksi` int NOT NULL AUTO_INCREMENT,
  `tgl_transaksi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_jenis` int NOT NULL,
  `id_bank` int NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `adm_tunai` decimal(15,2) NOT NULL DEFAULT '0.00',
  `adm_non_tunai` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_rekening_masuk` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_rekening_keluar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sisa_saldo_rekening` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_laci_masuk` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_laci_keluar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sisa_saldo_laci` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan_tambahan` text,
  PRIMARY KEY (`no_transaksi`),
  KEY `fk_jenis_transaksi` (`id_jenis`),
  KEY `fk_bank` (`id_bank`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaksi_brilink`
--

INSERT INTO `transaksi_brilink` (`no_transaksi`, `tgl_transaksi`, `id_jenis`, `id_bank`, `nominal`, `adm_tunai`, `adm_non_tunai`, `saldo_rekening_masuk`, `saldo_rekening_keluar`, `sisa_saldo_rekening`, `saldo_laci_masuk`, `saldo_laci_keluar`, `sisa_saldo_laci`, `keterangan_tambahan`) VALUES
(5, '2026-12-06 17:00:06', 1, 12, '100000.00', '5000.00', '0.00', '0.00', '0.00', '10000000.00', '5000.00', '100000.00', '4905000.00', '[Kas Laci] ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'Pemilik Toko', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2026-12-06 09:55:31', '2026-12-06 09:55:31'),
(2, 'Kasir Shift Pagi', 'kasir1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir', 1, '2026-12-06 09:55:31', '2026-12-06 09:55:31');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
